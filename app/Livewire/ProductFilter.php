<?php

namespace App\Livewire;

use App\Helpers\SiteSetting;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductFilter extends Component
{
    use WithPagination;

    #[Url(as: 'category')]
    public string $category = '';

    #[Url(as: 'min_price')]
    public string $minPrice = '';

    #[Url(as: 'max_price')]
    public string $maxPrice = '';

    #[Url(as: 'availability')]
    public string $availability = '';

    #[Url(as: 'sort')]
    public string $sort = 'relevance';

    public bool $filterOpen = false;

    public function toggleCategory(string $slug): void
    {
        $this->category = ($this->category === $slug) ? '' : $slug;
        $this->resetPage();
    }

    public function updatedMinPrice(): void    { $this->resetPage(); }
    public function updatedMaxPrice(): void    { $this->resetPage(); }
    public function updatedAvailability(): void { $this->resetPage(); }
    public function updatedSort(): void        { $this->resetPage(); }

    public function clearFilters(): void
    {
        $this->category     = '';
        $this->minPrice     = '';
        $this->maxPrice     = '';
        $this->availability = '';
        $this->sort         = 'relevance';
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with('category')
            ->where('is_active', true);

        if ($this->category) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->category));
        }

        if ($this->minPrice !== '') {
            $query->where('price', '>=', (float) $this->minPrice);
        }

        if ($this->maxPrice !== '') {
            $query->where('price', '<=', (float) $this->maxPrice);
        }

        if ($this->availability) {
            $query->where('stock_status', $this->availability);
        }

        match ($this->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest'     => $query->latest(),
            default      => $query->orderBy('sort_order')->orderBy('id'),
        };

        $products   = $query->paginate(16);
        $categories = Category::orderBy('sort_order')->get();

        $brands = Product::where('is_active', true)
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $hasFilters = $this->category || $this->minPrice !== '' || $this->maxPrice !== '' || $this->availability;

        $storedBanners = SiteSetting::get('banner_images', []);
        $bannerUrls = collect($storedBanners)
            ->filter(fn ($p) => Storage::disk('public')->exists($p))
            ->map(fn ($p) => Storage::url($p))
            ->values()
            ->all();
        if (empty($bannerUrls)) {
            $bannerUrls = ['/images/banner-1.png', '/images/banner-2.png', '/images/banner-3.png', '/images/banner-4.png'];
        }

        return view('livewire.product-filter', compact('products', 'categories', 'brands', 'hasFilters', 'bannerUrls'));
    }
}
