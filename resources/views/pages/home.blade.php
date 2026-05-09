@extends('layouts.app')

@section('title', 'Waterlift Energy Limited | Water & Energy Solutions in Kenya')
@section('meta_description', 'Shop elevated towers, solar water heaters, heatpumps, and booster pumps. Nairobi-based supplier serving Kenya.')

@php
use App\Models\Category;
use App\Models\Product;

$allCategories = Category::with(['products' => function ($q) {
    $q->where('is_active', true)->orderBy('sort_order')->orderBy('price');
}])->orderBy('sort_order')->get();

$featuredProducts = Product::with('category')
    ->where('is_active', true)
    ->where('is_featured', true)
    ->limit(8)
    ->get();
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

{{-- ============================================================
     HERO SECTION — fully responsive including large displays
     ============================================================ --}}
<section
    class="relative overflow-hidden"
    x-data="{
        current: 0,
        count: 4,
        next() { this.current = (this.current + 1) % this.count },
        prev() { this.current = (this.current - 1 + this.count) % this.count },
        init() { setInterval(() => this.next(), 5000) }
    }"
>
    {{-- Slides: use min-h-[70vh] so the hero always fills most of the viewport --}}
    <div class="relative min-h-[70vh] flex flex-col">

        @php $heroSlides = [
            '/images/hero-1.png',
            '/images/hero-2.png',
            '/images/hero-3.png',
            '/images/hero-4.png',
        ]; @endphp

        @foreach($heroSlides as $idx => $slide)
        <div
            x-show="current === {{ $idx }}"
            x-transition:enter="transition-opacity duration-700"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity duration-700"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
            style="{{ $idx === 0 ? '' : 'display:none' }}"
        >
            <img
                src="{{ $slide }}"
                alt="Waterlift Energy"
                class="w-full h-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-brand/70"></div>
        </div>
        @endforeach

        {{-- Hero content — centred, scales with viewport --}}
        <div class="relative z-10 flex flex-col items-center justify-center text-center flex-1 min-h-[70vh] px-4 sm:px-6 lg:px-8 py-20">

            <span class="inline-block bg-accent/20 border border-accent/40 text-accent text-xs sm:text-sm font-semibold uppercase tracking-widest px-4 py-1.5 rounded-full mb-5">
                Kenya's Water &amp; Energy Specialists
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white leading-tight mb-5 max-w-5xl">
                Clean Water &amp; Energy<br class="hidden sm:block">
                <span class="text-accent">Solutions for Kenya</span>
            </h1>

            <p class="text-white/80 text-sm sm:text-base md:text-lg lg:text-xl mb-8 sm:mb-10 max-w-2xl leading-relaxed">
                Elevated towers, solar water heaters, heatpumps, and booster pumps —
                delivered and installed across Kenya.
            </p>

            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <a href="{{ route('products.index') }}"
                   class="inline-block bg-accent hover:bg-orange-600 text-white font-bold px-8 sm:px-10 py-3.5 sm:py-4 rounded-xl text-base sm:text-lg shadow-lg transition-colors focus-visible:ring-2 focus-visible:ring-white">
                    Shop Products
                </a>
                <a href="{{ route('about') }}"
                   class="inline-block bg-white/10 hover:bg-white/20 border border-white/30 text-white font-semibold px-8 sm:px-10 py-3.5 sm:py-4 rounded-xl text-base sm:text-lg transition-colors focus-visible:ring-2 focus-visible:ring-white">
                    About Us
                </a>
            </div>
        </div>

        {{-- Prev / Next controls --}}
        <button @click="prev" aria-label="Previous slide"
                class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 bg-white/15 hover:bg-white/35 backdrop-blur-sm text-white rounded-full p-2.5 sm:p-3 transition-colors">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="next" aria-label="Next slide"
                class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 bg-white/15 hover:bg-white/35 backdrop-blur-sm text-white rounded-full p-2.5 sm:p-3 transition-colors">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Dot indicators --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex gap-2">
            @foreach($heroSlides as $idx => $slide)
            <button @click="current = {{ $idx }}"
                    :class="current === {{ $idx }} ? 'bg-white w-6' : 'bg-white/40 w-2'"
                    class="h-2 rounded-full transition-all duration-300"
                    aria-label="Go to slide {{ $idx + 1 }}">
            </button>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     CATEGORY PRODUCT SECTIONS — 4 products per category, dynamic
     ============================================================ --}}
@foreach($allCategories as $category)
    @php $topFour = $category->products->take(4); @endphp
    @if($topFour->isNotEmpty())
    <section class="py-12 sm:py-16 {{ $loop->odd ? 'bg-surface' : 'bg-white' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section header --}}
            <div class="flex items-center justify-between mb-6 sm:mb-8">
                <div>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-text">
                        {{ $category->name }}
                    </h2>
                    @if($category->description)
                    <p class="text-muted text-sm mt-1 hidden sm:block">{{ $category->description }}</p>
                    @endif
                </div>
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="flex-shrink-0 ml-4 text-sm font-semibold text-accent hover:text-orange-600 transition-colors whitespace-nowrap">
                    View all →
                </a>
            </div>

            {{-- 4-product grid: 2 cols on mobile, 4 on md+ --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
                @foreach($topFour as $product)
                <x-product-card :product="$product" />
                @endforeach
            </div>

        </div>
    </section>
    @endif
@endforeach

{{-- ============================================================
     SHOP BY CATEGORY CARDS
     ============================================================ --}}
<section class="py-14 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-text mb-6 sm:mb-8">Shop by Category</h2>
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($allCategories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="group rounded-xl overflow-hidden bg-white border border-border hover:border-brand hover:shadow-md transition-all duration-200">
                @if($category->image_path)
                <div class="h-32 sm:h-40 overflow-hidden">
                    <img src="{{ Storage::url($category->image_path) }}" alt="{{ $category->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                @else
                <div class="h-32 sm:h-40 bg-brand/10 flex items-center justify-center group-hover:bg-brand/20 transition-colors">
                    <span class="text-brand font-bold text-4xl">{{ substr($category->name, 0, 1) }}</span>
                </div>
                @endif
                <div class="p-3 sm:p-4 text-center">
                    <h3 class="font-semibold text-dark-text text-sm group-hover:text-brand transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="text-xs text-muted mt-0.5">
                        {{ $category->products->count() }} {{ Str::plural('product', $category->products->count()) }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     FEATURED PRODUCTS GRID
     ============================================================ --}}
@if($featuredProducts->isNotEmpty())
<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6 sm:mb-8">
            <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-text">Featured Products</h2>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-accent hover:text-orange-600 transition-colors whitespace-nowrap ml-4">View all →</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5">
            @foreach($featuredProducts as $product)
            <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     WHY WATERLIFT
     ============================================================ --}}
<section class="bg-surface py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-dark-text text-center mb-10">Why Choose Waterlift Energy?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @foreach([
                ['icon' => '🏗️', 'title' => 'Professional Installation', 'text' => 'Expert installation teams across Kenya.'],
                ['icon' => '🛡️', 'title' => 'Warranty Guaranteed',       'text' => 'All products backed by manufacturer warranty.'],
                ['icon' => '🇰🇪', 'title' => 'Kenya-Based',               'text' => 'Nairobi-based supplier with local support.'],
                ['icon' => '⚡',  'title' => 'Energy Efficient',          'text' => 'Solutions that reduce your energy bills.'],
            ] as $trust)
            <div class="bg-white rounded-xl p-5 sm:p-6 border border-border text-center">
                <div class="text-3xl sm:text-4xl mb-3">{{ $trust['icon'] }}</div>
                <h3 class="font-semibold text-dark-text mb-1 text-sm sm:text-base">{{ $trust['title'] }}</h3>
                <p class="text-sm text-muted leading-relaxed">{{ $trust['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     NEWSLETTER
     ============================================================ --}}
<section class="bg-brand py-14 sm:py-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 text-center">
        <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white mb-2">Stay Updated</h2>
        <p class="text-white/70 text-sm sm:text-base mb-6 sm:mb-8">
            Get notified about new products and special offers from Waterlift Energy.
        </p>
        @livewire('newsletter-form')
    </div>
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
