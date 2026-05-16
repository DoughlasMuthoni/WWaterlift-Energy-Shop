@extends('layouts.app')

@section('title', 'Waterlift Energy Limited | Water & Energy Solutions in Kenya')
@section('meta_description', 'Shop elevated towers, solar water heaters, heatpumps, and booster pumps. Nairobi-based supplier serving Kenya.')

@php
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

$allCategories = Category::with(['products' => function ($q) {
    $q->with('images')->where('is_active', true)->orderBy('sort_order')->orderBy('price');
}])->orderBy('sort_order')->get();

$featuredProducts = Product::with('category')
    ->where('is_active', true)
    ->where('is_featured', true)
    ->limit(10)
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
<div class="bg-[#F5F5F5]">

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

{{-- Hero Slider --}}
@php
$heroSlides = [
    [
        'image' => '/images/hero-1.png',
        'label' => 'Elevated Water Towers',
        'cta'   => 'Shop Towers',
        'href'  => route('products.index', ['category' => 'elevated-towers']),
    ],
    [
        'image' => '/images/hero-2.png',
        'label' => 'Solar Water Heaters',
        'cta'   => 'Shop Solar Heaters',
        'href'  => route('products.index', ['category' => 'solar-water-heaters']),
    ],
    [
        'image' => '/images/hero-3.png',
        'label' => 'Heat Pumps',
        'cta'   => 'Shop Heatpumps',
        'href'  => route('products.index', ['category' => 'heatpumps']),
    ],
    [
        'image' => '/images/hero-4.png',
        'label' => 'Booster Pumps',
        'cta'   => 'Shop Pumps',
        'href'  => route('products.index', ['category' => 'booster-pumps']),
    ],
];
@endphp

<section x-data="{
    current: 0,
    total: {{ count($heroSlides) }},
    next() { this.current = (this.current + 1) % this.total },
    prev() { this.current = (this.current - 1 + this.total) % this.total },
    init() { setInterval(() => this.next(), 6000) }
}" class="bg-brand">

    <div class="relative overflow-hidden bg-brand">

<img src="{{ $heroSlides[0]['image'] }}" alt="" aria-hidden="true"
             class="w-full h-auto block invisible pointer-events-none" fetchpriority="high">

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
            <img src="{{ $slide['image'] }}" alt="{{ $slide['label'] }}"
                 class="w-full h-full object-contain"
                 {{ $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"' }}>
        </div>
        @endforeach

        <button @click="prev" aria-label="Previous slide"
                class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-10 flex h-9 w-9 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-white/20 bg-black/25 text-white backdrop-blur-sm transition-all hover:bg-black/50 hover:scale-110 focus-visible:ring-2 focus-visible:ring-white">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="next" aria-label="Next slide"
                class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-10 flex h-9 w-9 sm:h-11 sm:w-11 items-center justify-center rounded-full border border-white/20 bg-black/25 text-white backdrop-blur-sm transition-all hover:bg-black/50 hover:scale-110 focus-visible:ring-2 focus-visible:ring-white">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        <div class="absolute top-3 right-3 z-10 hidden sm:flex items-center gap-1 rounded-full bg-black/30 backdrop-blur-sm px-2.5 py-1 text-xs font-mono text-white/80">
            <span x-text="current + 1" class="font-bold text-white"></span>
            <span>/</span>
            <span>{{ count($heroSlides) }}</span>
        </div>

        <div class="absolute bottom-0 left-0 right-0 z-10 flex h-1">
            @foreach($heroSlides as $idx => $slide)
            <button @click="current = {{ $idx }}"
                    class="flex-1 relative overflow-hidden bg-white/20 hover:bg-white/35 transition-colors focus-visible:outline-none"
                    aria-label="Go to slide {{ $idx + 1 }}">
                <span class="absolute inset-y-0 left-0 bg-accent transition-all duration-500 ease-out"
                      :style="current === {{ $idx }} ? 'width:100%' : 'width:0'"></span>
            </button>
            @endforeach
        </div>
    </div>

    {{-- CTA bar --}}
    <div class="bg-brand-dark border-t border-white/10 px-4 py-3 sm:py-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-white/60 text-sm hidden sm:block">
                @foreach($heroSlides as $idx => $slide)
                <span x-show="current === {{ $idx }}" style="{{ $idx === 0 ? '' : 'display:none' }}">
                    <span class="text-accent font-semibold">{{ $slide['label'] }}</span>
                </span>
                @endforeach
            </p>
            <div class="flex flex-wrap gap-2 justify-center sm:justify-end">
                @foreach($heroSlides as $idx => $slide)
                <a x-show="current === {{ $idx }}"
                   href="{{ $slide['href'] }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-sm transition-all hover:bg-white/20 focus-visible:ring-2 focus-visible:ring-white"
                   style="{{ $idx === 0 ? '' : 'display:none' }}">
                    {{ $slide['cta'] }}
                </a>
                @endforeach
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-accent px-5 py-2.5 text-sm font-bold text-white shadow-md transition-all hover:bg-accent-dark hover:shadow-lg focus-visible:ring-2 focus-visible:ring-white">
                    Shop All Products
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Trust bar --}}
    <div class="border-t border-white/10 bg-brand-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-10 lg:px-16">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-white/10">
                @php
                $trustItems = [
                    ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'text' => 'Nairobi-Based Supplier'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'text' => 'Warranty on All Products'],
                    ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'text' => 'Expert Installation Support'],
                    ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'text' => 'Secure PesaPal Checkout'],
                ];
                @endphp
                @foreach($trustItems as $item)
                <div class="flex items-center gap-2.5 px-3 py-3 sm:px-5 sm:py-4">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                    </svg>
                    <span class="text-white/70 text-xs sm:text-sm font-medium leading-tight">{{ $item['text'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Promotional Banner --}}
@php
use App\Helpers\SiteSetting;
$promoBanner = [
    'enabled'    => SiteSetting::get('promo_banner_enabled', false),
    'text'       => SiteSetting::get('promo_banner_text', ''),
    'bg'         => SiteSetting::get('promo_banner_bg', '#ee7f23'),
    'link'       => SiteSetting::get('promo_banner_link', ''),
    'link_label' => SiteSetting::get('promo_banner_link_label', ''),
    'expires_at' => SiteSetting::get('promo_banner_expires_at', ''),
];
$promoActive = $promoBanner['enabled']
    && !empty($promoBanner['text'])
    && (empty($promoBanner['expires_at']) || now()->lt(\Carbon\Carbon::parse($promoBanner['expires_at'])));
$promoExpiryMs = !empty($promoBanner['expires_at'])
    ? \Carbon\Carbon::parse($promoBanner['expires_at'])->timestamp * 1000
    : 0;
@endphp
@if($promoActive)
<div x-data="{
        show: true,
        expiry: {{ $promoExpiryMs }},
        days: 0, hours: 0, mins: 0, secs: 0,
        hasCountdown: {{ $promoExpiryMs > 0 ? 'true' : 'false' }},
        init() {
            if (!this.hasCountdown) return;
            this.tick();
            setInterval(() => this.tick(), 1000);
        },
        tick() {
            const diff = this.expiry - Date.now();
            if (diff <= 0) { this.show = false; return; }
            this.days  = Math.floor(diff / 86400000);
            this.hours = Math.floor((diff % 86400000) / 3600000);
            this.mins  = Math.floor((diff % 3600000) / 60000);
            this.secs  = Math.floor((diff % 60000) / 1000);
        },
        pad(n) { return String(n).padStart(2, '0'); }
     }"
     x-show="show" x-cloak
     style="background-color: {{ $promoBanner['bg'] }}">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-4">

        {{-- Text + CTA --}}
        <div class="flex-1 flex items-center justify-center gap-3 flex-wrap">
            <p class="text-white text-sm font-semibold text-center">{{ $promoBanner['text'] }}</p>
            @if($promoBanner['link'] && $promoBanner['link_label'])
            <a href="{{ $promoBanner['link'] }}"
               class="inline-flex items-center gap-1 bg-white/20 hover:bg-white/30 text-white text-xs font-bold px-3 py-1 rounded-full transition-colors border border-white/30">
                {{ $promoBanner['link_label'] }}
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endif
        </div>

        {{-- Countdown timer --}}
        @if($promoExpiryMs > 0)
        <div x-show="hasCountdown" class="flex items-center gap-1 flex-shrink-0">
            <template x-for="(unit, label) in [
                { val: days,  label: 'd' },
                { val: hours, label: 'h' },
                { val: mins,  label: 'm' },
                { val: secs,  label: 's' }
            ]" :key="label">
                <div class="flex items-end gap-0.5">
                    <div class="bg-white/20 rounded px-1.5 py-0.5 min-w-[28px] text-center">
                        <span class="text-white font-bold text-sm tabular-nums leading-none" x-text="pad(unit.val)"></span>
                    </div>
                    <span class="text-white/70 text-[10px] font-medium mb-0.5" x-text="unit.label"></span>
                </div>
                <span x-show="label !== 's'" class="text-white/60 text-xs font-bold -mt-1 mx-0.5">:</span>
            </template>
        </div>
        @endif

        {{-- Dismiss --}}
        <button @click="show = false" aria-label="Dismiss"
                class="flex-shrink-0 text-white/70 hover:text-white transition-colors focus-visible:ring-2 focus-visible:ring-white rounded">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
@endif

{{-- Category Quick Nav --}}
<div class="bg-white border-b border-border shadow-sm">
    <div class="overflow-x-auto scrollbar-hide">
        <div class="flex py-3 px-4 sm:px-6 lg:px-8 gap-1 min-w-max mx-auto" style="max-width:80rem">
            @foreach($allCategories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="flex-shrink-0 flex flex-col items-center gap-1.5 group py-1.5 px-3 rounded-xl hover:bg-surface transition-colors min-w-[72px]">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#F0F0F8] flex items-center justify-center border-2 border-transparent group-hover:border-accent transition-all overflow-hidden">
                    @if($category->image_path)
                    <img src="{{ Storage::url($category->image_path) }}" alt="{{ $category->name }}"
                         class="w-full h-full object-cover">
                    @else
                    <span class="text-brand font-bold text-lg">{{ substr($category->name, 0, 1) }}</span>
                    @endif
                </div>
                <span class="text-[11px] sm:text-xs text-dark-text font-medium group-hover:text-accent transition-colors text-center leading-tight">{{ $category->name }}</span>
            </a>
            @endforeach
            <a href="{{ route('products.index') }}"
               class="flex-shrink-0 flex flex-col items-center gap-1.5 group py-1.5 px-3 rounded-xl hover:bg-surface transition-colors min-w-[72px]">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-accent/10 flex items-center justify-center border-2 border-transparent group-hover:border-accent transition-all">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                    </svg>
                </div>
                <span class="text-[11px] sm:text-xs text-dark-text font-medium group-hover:text-accent transition-colors text-center">All Products</span>
            </a>
        </div>
    </div>
</div>

{{-- Category Carousels --}}
@foreach($allCategories as $category)
    @php $items = buildCarouselItems($category->products); @endphp
    @if(count($items) > 0)
    <section class="pt-0 pb-10 {{ $loop->odd ? 'bg-white' : 'bg-[#F4F4F9]' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Brand-colour section header --}}
            <div class="flex items-center justify-between bg-brand px-4 py-3 mb-6">
                <h2 class="text-white font-bold text-base sm:text-lg flex items-center gap-2">
                    <span class="inline-block w-1 h-5 rounded-full bg-accent flex-shrink-0"></span>
                    {{ $category->name }}
                </h2>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="text-accent text-xs font-semibold hover:text-white transition-colors border border-accent/60 hover:border-white/50 px-3 py-1 rounded-full flex items-center gap-1">
                    See all
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            {{-- Mobile: product + its datasheet image, 10 products --}}
            <div class="md:hidden space-y-3">
                @foreach($category->products->take(10) as $product)
                <div class="grid grid-cols-2 gap-3">
                    <x-product-card :product="$product" />
                    @php
                        $mobileImg    = $product->images->first();
                        $mobileImgUrl = $mobileImg
                            ? Storage::url($mobileImg->image_path)
                            : ($product->primary_image_path ? Storage::url($product->primary_image_path) : null);
                    @endphp
                    @if($mobileImgUrl)
                    <button type="button"
                            class="w-full rounded-xl overflow-hidden bg-white border border-border flex flex-col group cursor-zoom-in"
                            data-lightbox-src="{{ $mobileImgUrl }}"
                            onclick="window.dispatchEvent(new CustomEvent('open-lightbox',{detail:{src:this.dataset.lightboxSrc},bubbles:true}))">
                        <div class="aspect-square overflow-hidden relative bg-white flex items-center justify-center p-2">
                            <img src="{{ $mobileImgUrl }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-contain" loading="lazy">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20 pointer-events-none">
                                <svg class="w-6 h-6 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="p-2">
                            <p class="text-xs text-muted truncate">{{ $product->name }}</p>
                        </div>
                    </button>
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
                        <button type="button"
                                class="w-full rounded-xl overflow-hidden bg-white border border-border h-full flex flex-col group cursor-zoom-in"
                                data-lightbox-src="{{ $imgUrl }}"
                                onclick="window.dispatchEvent(new CustomEvent('open-lightbox',{detail:{src:this.dataset.lightboxSrc},bubbles:true}))">
                            <div class="aspect-square overflow-hidden relative bg-white flex items-center justify-center p-2">
                                <img src="{{ $imgUrl }}" alt="{{ $item['product']->name }}"
                                     class="w-full h-full object-contain" loading="lazy">
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/20 pointer-events-none">
                                    <svg class="w-8 h-8 text-white drop-shadow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="p-3">
                                <p class="text-xs text-muted truncate">{{ $item['product']->name }}</p>
                            </div>
                        </button>
                    @endif
                </div>
                @endforeach
            </div>

        </div>
    </section>
    @endif
@endforeach

{{-- Featured Products (Jumia-style panel) --}}
@if($featuredProducts->isNotEmpty())
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
    <div class="bg-white rounded-lg overflow-hidden shadow-sm">
        <div class="flex items-center justify-between bg-accent px-4 py-3">
            <h2 class="text-white font-bold text-base sm:text-lg flex items-center gap-2">
                <span class="inline-block w-1 h-5 rounded-full bg-white/50 flex-shrink-0"></span>
                Featured Products
            </h2>
            <a href="{{ route('products.index') }}"
               class="text-white text-xs font-semibold hover:text-white/80 transition-colors border border-white/40 hover:border-white/70 px-3 py-1 rounded-full flex items-center gap-1">
                View All
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-px bg-[#EFEFEF]">
            @foreach($featuredProducts as $product)
            @php $fImg = $product->primary_image_path ? Storage::url($product->primary_image_path) : null; @endphp
            <a href="{{ route('products.show', [$product->category->slug, $product->slug]) }}"
               class="group relative p-3 sm:p-4 bg-white hover:bg-[#FAFAFA] transition-colors block">
                @if($product->hasDiscount())
                <span class="absolute top-2 left-2 z-10 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm leading-none">
                    -{{ $product->discountPercentage() }}%
                </span>
                @endif
                <div class="aspect-square mb-3 flex items-center justify-center overflow-hidden">
                    @if($fImg)
                    <img src="{{ $fImg }}" alt="{{ $product->name }}"
                         class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                         loading="lazy">
                    @else
                    <div class="w-full h-full bg-[#F5F5F5] flex items-center justify-center rounded">
                        <span class="text-brand font-bold text-3xl">WE</span>
                    </div>
                    @endif
                </div>
                <p class="text-dark-text text-xs sm:text-sm leading-snug line-clamp-2 mb-2 min-h-[2.5rem]">{{ $product->name }}</p>
                <p class="text-accent font-bold text-sm sm:text-base leading-tight">{{ $product->formattedPrice() }}</p>
                @if($product->hasDiscount())
                <p class="text-muted text-xs line-through leading-tight">{{ $product->formattedCompareAtPrice() }}</p>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Why Waterlift --}}
<section class="bg-brand py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Our Promise</p>
            <h2 class="text-2xl font-bold text-white">Why Choose Waterlift Energy?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['path' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Professional Installation', 'text' => 'Expert installation teams serving homes and businesses across Kenya.'],
                ['path' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Warranty Guaranteed', 'text' => 'All products are backed by manufacturer warranty for your peace of mind.'],
                ['path' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Kenya-Based', 'text' => 'Nairobi-based with fast delivery and in-person support nationwide.'],
                ['path' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Energy Efficient', 'text' => 'Smart solutions that significantly reduce your monthly energy bills.'],
            ] as $item)
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 hover:bg-white/10 transition-colors">
                <div class="w-11 h-11 rounded-xl bg-accent/15 border border-accent/30 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['path'] }}"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-white mb-1.5">{{ $item['title'] }}</h3>
                <p class="text-sm text-white/60 leading-relaxed">{{ $item['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section class="bg-white py-14 border-t border-border">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Common Questions</p>
            <h2 class="text-2xl font-bold text-dark-text">Frequently Asked Questions</h2>
        </div>
        <div class="space-y-4">
            @foreach($faqs as $faq)
            <details class="group border border-border rounded-xl overflow-hidden">
                <summary class="flex items-center justify-between gap-4 px-5 py-4 cursor-pointer font-semibold text-dark-text text-sm hover:bg-surface transition-colors list-none">
                    {{ $faq->question }}
                    <svg class="w-4 h-4 text-muted flex-shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </summary>
                <div class="px-5 pb-4 pt-1 text-sm text-muted leading-relaxed border-t border-border">
                    {{ $faq->answer }}
                </div>
            </details>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Latest Articles --}}
@if($latestPosts->isNotEmpty())
<section class="bg-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-accent text-xs font-bold uppercase tracking-widest mb-1">Resources</p>
                <h2 class="text-2xl font-bold text-dark-text">Latest Articles</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-accent hover:underline hidden sm:block">View all →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($latestPosts as $post)
            <a href="{{ route('blog.show', $post) }}" class="group bg-surface rounded-xl overflow-hidden hover:shadow-md transition-shadow flex flex-col border border-border">
                @if($post->image_path)
                <div class="aspect-video overflow-hidden">
                    <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                @else
                <div class="aspect-video bg-brand/5 flex items-center justify-center">
                    <span class="text-brand font-bold text-2xl">WE</span>
                </div>
                @endif
                <div class="p-4 flex flex-col flex-1">
                    <p class="text-xs text-muted mb-1.5">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</p>
                    <h3 class="font-semibold text-dark-text text-sm leading-snug group-hover:text-brand transition-colors flex-1">{{ $post->title }}</h3>
                    @if($post->excerpt)
                    <p class="text-xs text-muted mt-2 line-clamp-2">{{ $post->excerpt }}</p>
                    @endif
                    <span class="mt-3 text-xs font-semibold text-accent">Read more →</span>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-6 sm:hidden">
            <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-accent hover:underline">View all articles →</a>
        </div>
    </div>
</section>
@endif

{{-- Newsletter --}}
<section class="bg-white py-20">
    <div class="max-w-xl mx-auto px-4 text-center">
        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-3">Stay in the Loop</p>
        <h2 class="text-2xl sm:text-3xl font-bold text-dark-text mb-3">Get Product Updates & Offers</h2>
        <p class="text-muted text-sm mb-8">Be the first to know about new arrivals, special deals, and energy-saving tips from Waterlift Energy.</p>
        @livewire('newsletter-form')
    </div>
</section>

</div>{{-- /bg-[#F5F5F5] --}}

@push('scripts')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": ["Organization", "LocalBusiness"],
    "name": "Waterlift Energy Limited",
    "url": "{{ config('app.url') }}",
    "logo": "{{ config('app.url') }}/images/logo.png",
    "image": "{{ config('app.url') }}/images/logo.png",
    "description": "Nairobi-based supplier of elevated water towers, solar water heaters, heatpumps, and booster pumps across Kenya.",
    "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Nairobi",
        "addressRegion": "Nairobi County",
        "addressCountry": "KE"
    },
    "geo": {
        "@@type": "GeoCoordinates",
        "latitude": -1.2921,
        "longitude": 36.8219
    },
    "areaServed": {
        "@@type": "Country",
        "name": "Kenya"
    },
    "contactPoint": {
        "@@type": "ContactPoint",
        "contactType": "customer service",
        "areaServed": "KE",
        "availableLanguage": ["English", "Swahili"]
    },
    "priceRange": "KES"
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "WebSite",
    "name": "Waterlift Energy Limited",
    "url": "{{ config('app.url') }}",
    "potentialAction": {
        "@@type": "SearchAction",
        "target": {
            "@@type": "EntryPoint",
            "urlTemplate": "{{ config('app.url') }}/search?q={search_term_string}"
        },
        "query-input": "required name=search_term_string"
    }
}
</script>
@if($faqs->isNotEmpty())
@php
$faqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $faqs->map(fn($f) => [
        '@type'          => 'Question',
        'name'           => $f->question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
    ])->toArray(),
];
@endphp
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endif
@endpush

@endsection
