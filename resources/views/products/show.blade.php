@extends('layouts.app')

@section('title', ($product->meta_title ?: $product->name) . ' | Waterlift Energy')
@section('meta_description', $product->meta_description ?: $product->short_description)
@if($product->primary_image_path)
@section('og_image', url(Storage::url($product->primary_image_path)))
@endif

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
            <div class="h-[320px] md:h-[380px] w-full bg-white rounded-2xl overflow-hidden cursor-zoom-in group relative shadow-sm flex items-center justify-center p-3"
                 @click="window.dispatchEvent(new CustomEvent('open-lightbox', { detail: { src: activeUrl }, bubbles: true }))">
                @if($firstUrl)
                <img :src="activeUrl" src="{{ $firstUrl }}" alt="{{ $product->name }}"
                     class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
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
                    <img src="{{ $img['url'] }}" alt="{{ $img['alt'] }}" class="w-full h-full object-contain p-1" loading="lazy">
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

            {{-- SKU + Brand + Share --}}
            <div class="flex items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-3 text-xs text-muted">
                    <span>SKU: <span class="font-medium text-dark-text">{{ $product->sku }}</span></span>
                    @if($product->brand)
                    <span class="text-border">|</span>
                    <span>Brand: <span class="font-medium text-dark-text">{{ $product->brand }}</span></span>
                    @endif
                </div>

                {{-- Share button --}}
                @php
                $shareUrl = url()->current() . '?utm_source=share&utm_medium=social';
                $shareText = urlencode($product->name . ' — ' . $product->formattedPrice() . ' | Waterlift Energy');
                $encodedUrl = urlencode($shareUrl);
                @endphp
                <div x-data="{ open: false, copied: false }" class="relative flex-shrink-0">
                    <button @click="open = !open" type="button"
                            class="flex items-center gap-1.5 text-xs text-muted hover:text-brand border border-border rounded-lg px-2.5 py-1.5 transition-colors focus-visible:ring-2 focus-visible:ring-brand">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        Share
                    </button>

                    <div x-show="open" @click.outside="open = false" x-cloak
                         class="absolute right-0 top-full mt-1.5 w-44 bg-white border border-border rounded-xl shadow-lg z-20 py-1.5 overflow-hidden">
                        {{-- Copy link --}}
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $shareUrl }}'); copied = true; setTimeout(() => { copied = false; open = false }, 1500)"
                                class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-dark-text hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-muted flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <span x-text="copied ? 'Copied!' : 'Copy link'"></span>
                        </button>
                        {{-- WhatsApp --}}
                        <a href="https://wa.me/?text={{ $shareText }}%20{{ $encodedUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-dark-text hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="#25D366">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            WhatsApp
                        </a>
                        {{-- X / Twitter --}}
                        <a href="https://twitter.com/intent/tweet?text={{ $shareText }}&url={{ $encodedUrl }}"
                           target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-dark-text hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                            Share on X
                        </a>
                    </div>
                </div>
            </div>

            {{-- Price block --}}
            <div class="bg-surface rounded-xl px-5 py-4 mb-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-0.5">Price</p>
                    <p class="text-3xl font-extrabold text-accent">{{ $product->formattedPrice() }}</p>
                    @if($product->hasDiscount())
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-sm text-muted line-through">{{ $product->formattedCompareAtPrice() }}</span>
                        <span class="text-xs font-bold text-white bg-red-500 px-2 py-0.5 rounded-full">-{{ $product->discountPercentage() }}% OFF</span>
                    </div>
                    @endif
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

            {{-- Back-in-stock alert --}}
            @if($product->stock_status !== 'in_stock')
            @livewire('stock-alert-form', ['product' => $product], key('alert-'.$product->id))
            @endif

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

    {{-- Reviews --}}
    @php
    $approvedReviews = $product->approvedReviews()->get();
    $avgRating = $product->averageRating();
    $reviewCount = $approvedReviews->count();
    @endphp
    <div class="mt-12 border-t border-border pt-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Left: summary + form --}}
            <div>
                <h2 class="text-xl font-bold text-dark-text mb-4">Customer Reviews</h2>

                @if($reviewCount > 0)
                <div class="bg-surface rounded-xl p-5 mb-6 text-center">
                    <p class="text-4xl font-extrabold text-dark-text">{{ number_format($avgRating, 1) }}</p>
                    <div class="flex justify-center gap-0.5 my-2">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                    <p class="text-sm text-muted">Based on {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</p>
                </div>
                @endif

                <h3 class="text-sm font-semibold text-dark-text mb-3">Write a Review</h3>
                @livewire('product-review-form', ['product' => $product], key('review-form-'.$product->id))
            </div>

            {{-- Right: review list --}}
            <div class="lg:col-span-2">
                @if($approvedReviews->isEmpty())
                <div class="flex flex-col items-center justify-center h-full py-12 text-center text-muted">
                    <svg class="w-10 h-10 mb-3 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <p class="text-sm">No reviews yet. Be the first to share your experience!</p>
                </div>
                @else
                <div class="space-y-5">
                    @foreach($approvedReviews as $review)
                    <div class="border border-border rounded-xl p-5">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div>
                                <div class="flex gap-0.5 mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    @endfor
                                </div>
                                @if($review->title)
                                <p class="font-semibold text-dark-text text-sm">{{ $review->title }}</p>
                                @endif
                            </div>
                            <span class="text-xs text-muted flex-shrink-0">{{ $review->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-sm text-dark-text leading-relaxed mb-2">{{ $review->body }}</p>
                        <p class="text-xs text-muted font-medium">— {{ $review->reviewer_name }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Q&A --}}
    <div class="mt-12 border-t border-border pt-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            {{-- Left: form --}}
            <div>
                <h2 class="text-xl font-bold text-dark-text mb-2">Product Q&amp;A</h2>
                <p class="text-sm text-muted mb-5">Have a question about this product? Ask our team.</p>
                @livewire('product-question-form', ['product' => $product], key('qa-form-'.$product->id))
            </div>

            {{-- Right: answered questions --}}
            <div class="lg:col-span-2">
                @if($product->approvedQuestions->isEmpty())
                <div class="flex flex-col items-center justify-center h-full py-12 text-center text-muted">
                    <svg class="w-10 h-10 mb-3 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm">No answered questions yet. Be the first to ask!</p>
                </div>
                @else
                <div class="space-y-4">
                    @foreach($product->approvedQuestions as $qa)
                    <div class="border border-border rounded-xl p-5">
                        <div class="flex items-start gap-3 mb-3">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-brand/10 text-brand text-xs font-bold flex items-center justify-center">Q</span>
                            <p class="text-sm font-semibold text-dark-text leading-snug">{{ $qa->question }}</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-6 h-6 rounded-full bg-accent/10 text-accent text-xs font-bold flex items-center justify-center">A</span>
                            <p class="text-sm text-dark-text leading-relaxed">{{ $qa->answer }}</p>
                        </div>
                        <p class="text-xs text-muted mt-3">Asked by {{ $qa->customer_name }} &bull; {{ $qa->created_at->format('d M Y') }}</p>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>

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
if ($reviewCount > 0) {
    $productSchema['aggregateRating'] = [
        '@type'       => 'AggregateRating',
        'ratingValue' => round($avgRating, 1),
        'reviewCount' => $reviewCount,
        'bestRating'  => 5,
        'worstRating' => 1,
    ];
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
