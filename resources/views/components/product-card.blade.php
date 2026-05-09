@props(['product'])

@php
$outOfStock = $product->stock_status === 'out_of_stock';
@endphp

<div class="product-card bg-white rounded-xl border border-border overflow-hidden flex flex-col h-full">

    {{-- Image --}}
    <a href="{{ route('products.show', [$product->category, $product]) }}"
       class="block aspect-square overflow-hidden bg-surface">
        @if($product->primary_image_path)
        <img
            src="{{ Storage::url($product->primary_image_path) }}"
            alt="{{ $product->name }}"
            class="w-full h-full object-cover"
            loading="lazy"
        >
        @else
        <div class="w-full h-full flex items-center justify-center bg-brand/10">
            <span class="text-brand font-bold text-2xl">WE</span>
        </div>
        @endif
    </a>

    <div class="p-4 flex flex-col flex-1">
        {{-- Category --}}
        <span class="text-xs text-muted font-medium uppercase tracking-wide mb-1">
            {{ $product->category->name }}
        </span>

        {{-- Name --}}
        <a href="{{ route('products.show', [$product->category, $product]) }}"
           class="font-semibold text-dark-text hover:text-brand text-sm leading-snug mb-2 flex-1">
            {{ $product->name }}
        </a>

        {{-- Price --}}
        <p class="text-accent font-bold text-lg mb-3">{{ $product->formattedPrice() }}</p>

        {{-- Stock badge --}}
        <div class="mb-3">
            @if($product->stock_status === 'in_stock')
            <span class="inline-flex items-center text-xs font-medium text-success bg-success/10 px-2 py-0.5 rounded-full">In Stock</span>
            @elseif($product->stock_status === 'made_to_order')
            <span class="inline-flex items-center text-xs font-medium text-brand bg-brand/10 px-2 py-0.5 rounded-full">Made to Order</span>
            @else
            <span class="inline-flex items-center text-xs font-medium text-muted bg-surface px-2 py-0.5 rounded-full">Out of Stock</span>
            @endif
        </div>

        {{-- Inline x-data avoids Alpine.data() named-component timing races with Livewire morphs --}}
        <div x-data="{
            loading: false,
            added: false,
            outOfStock: {{ $outOfStock ? 'true' : 'false' }},
            async addToCart() {
                await window.cartAddProduct({{ $product->id }}, @js($product->toGa4Item()), this);
            }
        }">
            <button
                @click="addToCart"
                :disabled="loading || added || outOfStock"
                class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2 px-4 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
                aria-label="Add {{ $product->name }} to cart"
            >
                <span x-show="!loading && !added" style="display: inline;">
                    {{ $outOfStock ? 'Out of Stock' : 'Add to Cart' }}
                </span>
                <span x-show="loading" style="display: none;">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </span>
                <span x-show="added" style="display: none;" class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Added!
                </span>
            </button>
        </div>
    </div>

</div>
