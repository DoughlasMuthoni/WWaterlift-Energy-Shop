@extends('layouts.app')

@section('title', ($product->meta_title ?: $product->name) . ' | Waterlift Energy')
@section('meta_description', $product->meta_description ?: $product->short_description)

@section('datalayer_init')
dataLayer.push({ ecommerce: null });
dataLayer.push({
    event: 'view_item',
    ecommerce: {
        currency: 'KES',
        value: {{ $product->price }},
        items: [{!! json_encode($product->toGa4Item()) !!}]
    }
});
@endsection

@section('content')

{{-- Lightbox — fixed overlay, lives outside all layout grids --}}
<div x-data="{ src: null }"
     @open-lightbox.window="src = $event.detail.src"
     @keydown.escape.window="src = null">
    <template x-if="src">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4"
             @click.self="src = null"
             x-transition:enter="transition duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100">
            <div class="relative max-w-4xl w-full">
                <img :src="src" class="w-full max-h-[85vh] object-contain rounded-xl shadow-2xl" alt="Product image">
                <button @click="src = null"
                        class="absolute -top-3 -right-3 bg-white text-dark-text rounded-full w-8 h-8 flex items-center justify-center shadow-lg hover:bg-surface text-lg font-bold"
                        aria-label="Close">✕</button>
            </div>
        </div>
    </template>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <x-breadcrumb :crumbs="[
        'Home' => route('home'),
        'Products' => route('products.index'),
        $category->name => route('products.index', ['category' => $category->slug]),
        $product->name => '#'
    ]" />

    {{-- Main product section: 2 true columns --}}
    @php
    $allImages = collect();
    if ($product->primary_image_path) {
        $allImages->push(['url' => Storage::url($product->primary_image_path), 'alt' => $product->name]);
    }
    foreach ($product->images as $img) {
        $allImages->push(['url' => Storage::url($img->image_path), 'alt' => $img->alt_text ?: $product->name]);
    }
    $firstUrl = $allImages->first()['url'] ?? null;
    @endphp

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

        {{-- LEFT: Image gallery --}}
        <div class="lg:sticky lg:top-6" x-data="{ activeUrl: @js($firstUrl) }">

            {{-- Main image --}}
            <div class="h-[320px] md:h-[380px] w-full bg-surface rounded-2xl overflow-hidden cursor-zoom-in group relative shadow-sm"
                 @click="window.dispatchEvent(new CustomEvent('open-lightbox', { detail: { src: activeUrl }, bubbles: true }))">
                @if($firstUrl)
                <img :src="activeUrl" alt="{{ $product->name }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/10 rounded-2xl">
                    <div class="bg-white/80 backdrop-blur-sm rounded-full p-3 shadow">
                        <svg class="w-6 h-6 text-dark-text" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                        </svg>
                    </div>
                </div>
                @else
                <div class="w-full h-full flex items-center justify-center bg-brand/10">
                    <span class="text-brand font-bold text-5xl">WE</span>
                </div>
                @endif
            </div>

            {{-- Thumbnails --}}
            @if($allImages->count() > 1)
            <div class="flex gap-2.5 mt-3 overflow-x-auto pb-1">
                @foreach($allImages as $img)
                <button @click="activeUrl = '{{ $img['url'] }}'"
                        :class="activeUrl === '{{ $img['url'] }}' ? 'border-brand ring-1 ring-brand' : 'border-transparent hover:border-brand/40'"
                        class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition-all focus-visible:border-brand bg-surface">
                    <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" class="w-full h-full object-cover" loading="lazy">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        {{-- RIGHT: Product info --}}
        <div class="flex flex-col gap-0">

            {{-- Category + badges --}}
            <div class="flex items-center gap-2 mb-3">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                   class="text-xs font-semibold uppercase tracking-widest text-brand hover:text-accent transition-colors">
                    {{ $category->name }}
                </a>
                @if($product->is_featured)
                <span class="text-[10px] font-bold uppercase tracking-wider bg-accent text-white px-2 py-0.5 rounded-full">Featured</span>
                @endif
            </div>

            {{-- Name --}}
            <h1 class="text-2xl md:text-3xl font-bold text-dark-text leading-tight mb-1">{{ $product->name }}</h1>

            {{-- SKU + Brand --}}
            <div class="flex items-center gap-3 text-xs text-muted mb-5">
                <span>SKU: <span class="font-medium text-dark-text">{{ $product->sku }}</span></span>
                @if($product->brand)
                <span class="text-border">|</span>
                <span>Brand: <span class="font-medium text-dark-text">{{ $product->brand }}</span></span>
                @endif
            </div>

            {{-- Price block --}}
            <div class="bg-surface rounded-xl px-5 py-4 mb-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-0.5">Price</p>
                    <p class="text-3xl font-extrabold text-accent">{{ $product->formattedPrice() }}</p>
                </div>
                {{-- Stock --}}
                <div>
                    @if($product->stock_status === 'in_stock')
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-success bg-success/10 px-3 py-1.5 rounded-full">
                        <span class="w-1.5 h-1.5 bg-success rounded-full"></span> In Stock
                    </span>
                    @elseif($product->stock_status === 'made_to_order')
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand bg-brand/10 px-3 py-1.5 rounded-full">
                        <span class="w-1.5 h-1.5 bg-brand rounded-full"></span> Made to Order
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted bg-surface border border-border px-3 py-1.5 rounded-full">
                        <span class="w-1.5 h-1.5 bg-muted rounded-full"></span> Out of Stock
                    </span>
                    @endif
                </div>
            </div>

            {{-- Short description --}}
            @if($product->short_description)
            <p class="text-dark-text leading-relaxed mb-5 text-sm">{{ $product->short_description }}</p>
            @endif

            {{-- Add to Cart --}}
            <div class="mb-5">
                @livewire('add-to-cart-button', ['product' => $product], key('pdp-'.$product->id))
            </div>

            {{-- Trust badges --}}
            <div class="grid grid-cols-3 gap-3 mb-6">
                <div class="flex flex-col items-center text-center gap-1 bg-surface rounded-xl p-3">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="text-[10px] font-semibold text-dark-text leading-tight">Warranty</span>
                </div>
                <div class="flex flex-col items-center text-center gap-1 bg-surface rounded-xl p-3">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-[10px] font-semibold text-dark-text leading-tight">Kenya-Based</span>
                </div>
                <div class="flex flex-col items-center text-center gap-1 bg-surface rounded-xl p-3">
                    <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span class="text-[10px] font-semibold text-dark-text leading-tight">Expert Support</span>
                </div>
            </div>

            {{-- Specifications --}}
            @if($product->specifications->isNotEmpty())
            <div class="border border-border rounded-xl overflow-hidden">
                <div class="bg-surface px-4 py-2.5 border-b border-border">
                    <h2 class="text-sm font-semibold text-dark-text">Specifications</h2>
                </div>
                <div class="divide-y divide-border">
                    @foreach($product->specifications as $spec)
                    <div class="flex px-4 py-2.5 text-sm">
                        <span class="w-2/5 text-muted font-medium flex-shrink-0">{{ $spec->spec_key }}</span>
                        <span class="flex-1 text-dark-text">{{ $spec->spec_value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- Full description --}}
    @if($product->description)
    <div class="mt-12 border-t border-border pt-10">
        <h2 class="text-xl font-bold text-dark-text mb-5">Product Details</h2>
        <div class="bg-surface rounded-2xl p-6 md:p-8 text-dark-text leading-relaxed text-sm max-w-4xl">
            {!! nl2br(e($product->description)) !!}
        </div>
    </div>
    @endif

    {{-- Related Products --}}
    @if($related->isNotEmpty())
    <div class="mt-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-dark-text">You Might Also Like</h2>
            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
               class="text-sm text-accent font-medium hover:underline">See all in {{ $category->name }} →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($related as $relProduct)
            <x-product-card :product="$relProduct" />
            @endforeach
        </div>
    </div>
    @endif

</div>

{{-- JSON-LD --}}
@push('scripts')
@php
$availability = match($product->stock_status) {
    'in_stock' => 'https://schema.org/InStock',
    'out_of_stock' => 'https://schema.org/OutOfStock',
    default => 'https://schema.org/PreOrder',
};
$productSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product->name,
    'sku' => $product->sku,
    'description' => $product->short_description ?? '',
    'offers' => [
        '@type' => 'Offer',
        'priceCurrency' => 'KES',
        'price' => (string) $product->price,
        'availability' => $availability,
    ],
];
if ($product->brand) {
    $productSchema['brand'] = ['@type' => 'Brand', 'name' => $product->brand];
}
if ($product->primary_image_path) {
    $productSchema['image'] = url(Storage::url($product->primary_image_path));
}
$breadcrumbSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => route('products.index')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name, 'item' => route('products.index', ['category' => $category->slug])],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name],
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema) !!}</script>
@endpush

@endsection
