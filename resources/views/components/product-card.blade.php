@props(['product'])

@php
$outOfStock = $product->stock_status === 'out_of_stock';
@endphp

<div class="product-card bg-white rounded-xl border border-border overflow-hidden flex flex-col h-full">

    {{-- Image --}}
    <div class="relative">
        <a href="{{ route('products.show', [$product->category, $product]) }}"
           class="block aspect-square overflow-hidden bg-white flex items-center justify-center p-2">
            @if($product->primary_image_path)
            <img
                src="{{ Storage::url($product->primary_image_path) }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-contain"
                loading="lazy"
            >
            @else
            <div class="w-full h-full flex items-center justify-center bg-brand/10">
                <span class="text-brand font-bold text-2xl">WE</span>
            </div>
            @endif
        </a>
        @auth
        @php $isWishlisted = \App\Models\WishlistItem::where('user_id', auth()->id())->where('product_id', $product->id)->exists(); @endphp
        <div x-data="{ wishlisted: {{ $isWishlisted ? 'true' : 'false' }} }"
             class="absolute top-2 right-2 z-10">
            <button type="button"
                    @click.prevent="
                        fetch('{{ route('account.wishlist.toggle', $product) }}', {
                            method: 'POST',
                            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
                        }).then(r => r.json()).then(d => {
                            wishlisted = d.wishlisted;
                            window.dispatchEvent(new CustomEvent('wishlist-updated', { detail: { delta: d.wishlisted ? 1 : -1 } }));
                        })
                    "
                    class="w-8 h-8 rounded-full bg-white shadow-md flex items-center justify-center hover:scale-110 transition-transform focus-visible:ring-2 focus-visible:ring-accent"
                    :aria-label="wishlisted ? 'Remove from wishlist' : 'Save to wishlist'">
                <svg class="w-4 h-4 transition-colors" :fill="wishlisted ? '#ee7f23' : 'none'" stroke="#ee7f23" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
        </div>
        @endauth
    </div>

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
        <div class="mb-3">
            <p class="text-accent font-bold text-lg leading-tight">{{ $product->formattedPrice() }}</p>
            @if($product->hasDiscount())
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-xs text-muted line-through">{{ $product->formattedCompareAtPrice() }}</span>
                <span class="text-[10px] font-bold text-white bg-red-500 px-1.5 py-0.5 rounded-full">-{{ $product->discountPercentage() }}%</span>
            </div>
            @endif
        </div>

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
