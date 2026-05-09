@extends('layouts.app')

@section('title', 'Waterlift Energy Limited | Water & Energy Solutions in Kenya')
@section('meta_description', 'Shop elevated towers, solar water heaters, heatpumps, and booster pumps. Nairobi-based supplier serving Kenya.')

@php
use App\Models\Category;
use App\Models\Product;

$allCategories = Category::with(['products' => function ($q) {
    $q->with('images')->where('is_active', true)->orderBy('sort_order')->orderBy('price');
}])->orderBy('sort_order')->get();

$featuredProducts = Product::with('category')
    ->where('is_active', true)
    ->where('is_featured', true)
    ->limit(8)
    ->get();

function buildCarouselItems($products): array {
    $items = [];
    foreach ($products as $product) {
        $items[] = ['type' => 'product', 'product' => $product];
        foreach ($product->images as $img) {
            $items[] = ['type' => 'image', 'product' => $product, 'path' => $img->image_path];
        }
    }
    return $items;
}
@endphp

@section('datalayer_init')
dataLayer.push({ event: 'view_item_list', ecommerce: null });
dataLayer.push({
    event: 'view_item_list',
    ecommerce: {
        item_list_name: 'Homepage Featured',
        items: {!! $featuredProducts->map(fn($p) => $p->toGa4Item())->toJson() !!}
    }
});
@endsection

@section('content')

{{-- Page-level lightbox --}}
<div x-data="{ src: null }"
     x-on:open-lightbox.window="src = $event.detail.src"
     x-on:keydown.escape.window="src = null">
    <div x-show="src"
         style="display:none"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4"
         x-transition:enter="transition duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="src = null">
        <div class="relative max-w-4xl w-full">
            <img :src="src" class="w-full max-h-[85vh] object-contain rounded-xl shadow-2xl" alt="Product image">
            <button @click="src = null"
                    class="absolute -top-3 -right-3 bg-white text-dark-text rounded-full w-8 h-8 flex items-center justify-center shadow-lg hover:bg-surface text-lg font-bold"
                    aria-label="Close">✕</button>
        </div>
    </div>
</div>

{{-- Hero Image Slider --}}
<section class="relative overflow-hidden" x-data="{
    current: 0,
    count: 4,
    next() { this.current = (this.current + 1) % this.count },
    prev() { this.current = (this.current - 1 + this.count) % this.count },
    init() { setInterval(() => this.next(), 5000) }
}">
    {{-- Height: viewport-relative on mobile, fixed pixel on larger screens --}}
    <div class="relative h-[55vh] min-h-[300px] sm:h-[60vh] md:h-[620px] lg:h-[720px] xl:h-[820px] 2xl:h-[900px]">

        @php $heroSlides = ['/images/hero-1.png', '/images/hero-2.png', '/images/hero-3.png', '/images/hero-4.png']; @endphp
        @foreach($heroSlides as $idx => $slide)
        <div x-show="current === {{ $idx }}"
             x-transition:enter="transition-opacity duration-700"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-700"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0"
             style="{{ $idx === 0 ? '' : 'display:none' }}">
            <img src="{{ $slide }}" alt="Waterlift Energy" class="w-full h-full object-cover object-top sm:object-center">
            <div class="absolute inset-0 bg-brand/65"></div>
        </div>
        @endforeach

        {{-- Centred CTA --}}
        <div class="absolute inset-0 z-10 flex items-center justify-center px-4">
            <a href="{{ route('products.index') }}"
               class="inline-block bg-accent hover:bg-accent-dark text-white font-bold px-7 py-3.5 sm:px-10 sm:py-4 rounded-xl text-base sm:text-xl shadow-lg transition-colors focus-visible:ring-2 focus-visible:ring-white">
                Shop Products
            </a>
        </div>

        {{-- Prev / Next --}}
        <button @click="prev" aria-label="Previous slide"
                class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white rounded-full p-2 sm:p-2.5 transition-colors">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="next" aria-label="Next slide"
                class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 backdrop-blur-sm text-white rounded-full p-2 sm:p-2.5 transition-colors">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Dot indicators --}}
        <div class="absolute bottom-4 sm:bottom-5 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($heroSlides as $idx => $slide)
            <button @click="current = {{ $idx }}"
                    :class="current === {{ $idx }} ? 'bg-white w-6' : 'bg-white/50 w-2'"
                    class="h-2 rounded-full transition-all duration-300"
                    aria-label="Go to slide {{ $idx + 1 }}">
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- Dynamic Category Carousels --}}
@foreach($allCategories as $category)
    @php $items = buildCarouselItems($category->products); @endphp
    @if(count($items) > 0)
    <section class="py-10 {{ $loop->odd ? 'bg-surface' : '' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-dark-text">{{ $category->name }}</h2>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="text-sm text-accent font-medium hover:underline">See all →</a>
            </div>
            {{-- Mobile: 2 rows, each row = product card + its gallery image --}}
            <div class="md:hidden space-y-3">
                @foreach($category->products->take(2) as $product)
                <div class="grid grid-cols-2 gap-3">
                    <x-product-card :product="$product" />
                    @php
                        $mobileImg = $product->images->first();
                        $mobileImgUrl = $mobileImg
                            ? Storage::url($mobileImg->image_path)
                            : ($product->primary_image_path ? Storage::url($product->primary_image_path) : null);
                    @endphp
                    @if($mobileImgUrl)
                    <div class="rounded-xl overflow-hidden bg-white border border-border flex flex-col group cursor-zoom-in"
                         data-lightbox-src="{{ $mobileImgUrl }}"
                         onclick="window.dispatchEvent(new CustomEvent('open-lightbox',{detail:{src:this.dataset.lightboxSrc},bubbles:true}))">
                        <div class="aspect-square overflow-hidden relative">
                            <img src="{{ $mobileImgUrl }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-125"
                                 loading="lazy">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                                <svg class="w-6 h-6 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="p-2">
                            <p class="text-xs text-muted truncate">{{ $product->name }}</p>
                        </div>
                    </div>
                    @else
                    <div class="rounded-xl bg-brand/10 flex items-center justify-center aspect-square">
                        <span class="text-brand font-bold text-2xl">WE</span>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Desktop: horizontal scroll carousel --}}
            <div class="hidden md:flex gap-4 overflow-x-auto snap-carousel pb-4 -mx-4 px-4">
                @foreach($items as $item)
                <div class="flex-shrink-0 snap-start {{ $item['type'] === 'image' ? 'w-48' : 'w-56' }}">
                    @if($item['type'] === 'product')
                        <x-product-card :product="$item['product']" />
                    @else
                        @php $imgUrl = Storage::url($item['path']); @endphp
                        <div class="rounded-xl overflow-hidden bg-white border border-border h-full flex flex-col group cursor-zoom-in"
                             data-lightbox-src="{{ $imgUrl }}"
                             onclick="window.dispatchEvent(new CustomEvent('open-lightbox',{detail:{src:this.dataset.lightboxSrc},bubbles:true}))">
                            <div class="aspect-square overflow-hidden relative">
                                <img src="{{ $imgUrl }}" alt="{{ $item['product']->name }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-125"
                                     loading="lazy">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20">
                                    <svg class="w-8 h-8 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-3">
                                <p class="text-xs text-muted truncate">{{ $item['product']->name }}</p>
                            </div>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endforeach

{{-- Shop by Category --}}
<section class="{{ $allCategories->filter(fn($c) => $c->products->isNotEmpty())->count() % 2 === 0 ? 'bg-surface' : '' }} py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-dark-text mb-6">Shop by Category</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($allCategories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="group rounded-xl overflow-hidden bg-white border border-border hover:border-brand transition-colors">
                @if($category->image_path)
                <div class="h-36 overflow-hidden">
                    <img src="{{ Storage::url($category->image_path) }}" alt="{{ $category->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                @else
                <div class="h-36 bg-brand/10 flex items-center justify-center group-hover:bg-brand/20 transition-colors">
                    <span class="text-brand font-bold text-4xl">{{ substr($category->name, 0, 1) }}</span>
                </div>
                @endif
                <div class="p-4 text-center">
                    <h3 class="font-semibold text-dark-text text-sm group-hover:text-brand transition-colors">{{ $category->name }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Products Grid --}}
@if($featuredProducts->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-dark-text">Featured Products</h2>
        <a href="{{ route('products.index') }}" class="text-sm text-accent font-medium hover:underline">View all →</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($featuredProducts as $product)
        <x-product-card :product="$product" />
        @endforeach
    </div>
</section>
@endif

{{-- Why Waterlift --}}
<section class="bg-surface py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-dark-text text-center mb-10">Why Choose Waterlift Energy?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => '🏗️', 'title' => 'Professional Installation', 'text' => 'Expert installation teams across Kenya.'],
                ['icon' => '🛡️', 'title' => 'Warranty Guaranteed', 'text' => 'All products backed by manufacturer warranty.'],
                ['icon' => '🇰🇪', 'title' => 'Kenya-Based', 'text' => 'Nairobi-based supplier with local support.'],
                ['icon' => '⚡', 'title' => 'Energy Efficient', 'text' => 'Solutions that reduce your energy bills.'],
            ] as $trust)
            <div class="bg-white rounded-xl p-6 border border-border text-center">
                <div class="text-3xl mb-3">{{ $trust['icon'] }}</div>
                <h3 class="font-semibold text-dark-text mb-1">{{ $trust['title'] }}</h3>
                <p class="text-sm text-muted">{{ $trust['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Newsletter --}}
<section class="max-w-2xl mx-auto px-4 py-14 text-center">
    <h2 class="text-xl font-bold text-dark-text mb-2">Stay Updated</h2>
    <p class="text-muted text-sm mb-6">Get notified about new products and special offers.</p>
    @livewire('newsletter-form')
</section>

@push('scripts')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Organization",
    "name": "Waterlift Energy Limited",
    "url": "{{ config('app.url') }}",
    "logo": "{{ config('app.url') }}/images/logo.png",
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+254-700-000-000",
        "contactType": "customer service",
        "areaServed": "KE"
    }
}
</script>
@endpush

@endsection
