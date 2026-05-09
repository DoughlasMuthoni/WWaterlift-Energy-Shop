<div>
    @if($added)
    <button disabled class="w-full bg-success text-white font-semibold py-2 px-4 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        Added!
    </button>
    @else
    <button
        wire:click="addToCart"
        wire:loading.attr="disabled"
        @if($product->stock_status === 'out_of_stock') disabled @endif
        class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2 px-4 rounded-lg text-sm flex items-center justify-center gap-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2"
    >
        <span wire:loading.remove wire:target="addToCart" style="display: inline;">
            @if($product->stock_status === 'out_of_stock')
                Out of Stock
            @else
                Add to Cart
            @endif
        </span>
        <span wire:loading wire:target="addToCart" style="display: none;">Adding...</span>
    </button>
    @endif
</div>
