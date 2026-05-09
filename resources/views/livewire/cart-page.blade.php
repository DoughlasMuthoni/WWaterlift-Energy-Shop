<div>
    @if($cart->items->isEmpty())
    <div class="text-center py-16">
        <svg class="w-16 h-16 text-muted mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <h2 class="text-xl font-semibold text-dark-text mb-2">Your cart is empty</h2>
        <a href="{{ route('products.index') }}" class="text-accent hover:underline font-medium">Browse products →</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Line items --}}
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart->items as $item)
            <div class="bg-white border border-border rounded-xl p-4 flex gap-4">
                {{-- Image --}}
                <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-surface">
                    @if($item->product->primary_image_path)
                    <img src="{{ Storage::url($item->product->primary_image_path) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-brand/10">
                        <span class="text-brand font-bold text-sm">WE</span>
                    </div>
                    @endif
                </div>

                {{-- Details --}}
                <div class="flex-1 min-w-0">
                    <a href="{{ route('products.show', [$item->product->category, $item->product]) }}" class="font-semibold text-dark-text text-sm hover:text-brand leading-snug">{{ $item->product->name }}</a>
                    <p class="text-accent font-bold mt-1">KES {{ number_format($item->unit_price, 0) }}</p>

                    {{-- Qty controls --}}
                    <div class="flex items-center gap-3 mt-2">
                        <div class="flex items-center border border-border rounded-lg overflow-hidden">
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="w-8 h-8 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors focus-visible:ring-2 focus-visible:ring-brand" aria-label="Decrease quantity">−</button>
                            <span class="w-8 text-center text-sm font-medium" aria-label="Quantity: {{ $item->quantity }}">{{ $item->quantity }}</span>
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="w-8 h-8 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors focus-visible:ring-2 focus-visible:ring-brand" aria-label="Increase quantity">+</button>
                        </div>
                        <button wire:click="removeItem({{ $item->id }})" class="text-xs text-muted hover:text-red-500 transition-colors focus-visible:ring-2 focus-visible:ring-red-500 rounded">Remove</button>
                    </div>
                </div>

                {{-- Subtotal --}}
                <div class="text-right">
                    <p class="font-bold text-dark-text">KES {{ number_format($item->subtotal(), 0) }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Order Summary --}}
        <div>
            <div class="bg-surface rounded-xl p-6 sticky top-20">
                <h2 class="font-bold text-dark-text text-lg mb-4">Order Summary</h2>
                <div class="space-y-2 text-sm mb-4">
                    <div class="flex justify-between text-muted">
                        <span>Subtotal</span>
                        <span>KES {{ number_format($total, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-muted">
                        <span>Shipping</span>
                        <span>Calculated at checkout</span>
                    </div>
                </div>
                <div class="border-t border-border pt-3 mb-4">
                    <div class="flex justify-between font-bold text-dark-text">
                        <span>Total</span>
                        <span>KES {{ number_format($total, 0) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}"
                   onclick="dataLayer.push({ecommerce:null}); dataLayer.push({event:'begin_checkout', ecommerce:{currency:'KES', value:{{ $total }}, items: {!! $cart->items->map(fn($i) => $i->product->toGa4Item($i->quantity))->toJson() !!}}});"
                   class="block w-full bg-accent hover:bg-accent-dark text-white font-bold text-center py-3 rounded-lg transition-colors focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
