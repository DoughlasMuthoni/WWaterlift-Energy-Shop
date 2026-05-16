<div>
    @if($cart->items->isEmpty())
    {{-- Empty state --}}
    <div class="flex flex-col items-center justify-center py-24 text-center px-4">
        <div class="w-24 h-24 rounded-full bg-surface flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-dark-text mb-2">Your cart is empty</h2>
        <p class="text-sm text-muted mb-8 max-w-xs">Looks like you haven't added anything yet. Browse our products and find the right solution for you.</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white font-bold px-8 py-3 rounded-xl text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Browse Products
        </a>
    </div>

    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Line items --}}
        <div class="lg:col-span-2 space-y-3">

            {{-- Header row --}}
            <div class="hidden sm:grid grid-cols-12 gap-4 px-4 py-2 text-xs font-semibold text-muted uppercase tracking-wide">
                <div class="col-span-6">Product</div>
                <div class="col-span-3 text-center">Quantity</div>
                <div class="col-span-3 text-right">Subtotal</div>
            </div>

            @foreach($cart->items as $item)
            <div class="bg-white border border-border rounded-2xl p-4 sm:p-5 grid grid-cols-12 gap-4 items-center group hover:border-brand/30 hover:shadow-sm transition-all"
                 wire:key="cart-item-{{ $item->id }}">

                {{-- Image --}}
                <div class="col-span-3 sm:col-span-2">
                    <a href="{{ route('products.show', [$item->product->category, $item->product]) }}"
                       class="block w-full aspect-square rounded-xl overflow-hidden bg-surface border border-border">
                        @if($item->product->primary_image_path)
                        <img src="{{ Storage::url($item->product->primary_image_path) }}"
                             alt="{{ $item->product->name }}"
                             class="w-full h-full object-contain p-1">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-brand/10">
                            <span class="text-brand font-bold text-xs">WE</span>
                        </div>
                        @endif
                    </a>
                </div>

                {{-- Name + price --}}
                <div class="col-span-9 sm:col-span-4">
                    <a href="{{ route('products.show', [$item->product->category, $item->product]) }}"
                       class="font-semibold text-dark-text text-sm leading-snug hover:text-brand transition-colors line-clamp-2">
                        {{ $item->product->name }}
                    </a>
                    <p class="text-xs text-muted mt-0.5">{{ $item->product->category->name }}</p>
                    <p class="text-accent font-bold text-sm mt-1">KES {{ number_format($item->unit_price, 0) }}</p>

                    {{-- Mobile: qty + remove inline --}}
                    <div class="flex items-center gap-3 mt-3 sm:hidden">
                        <div class="flex items-center border border-border rounded-xl overflow-hidden">
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                    class="w-8 h-8 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors"
                                    aria-label="Decrease">−</button>
                            <span class="w-8 text-center text-sm font-semibold">{{ $item->quantity }}</span>
                            <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                    class="w-8 h-8 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors"
                                    aria-label="Increase">+</button>
                        </div>
                        <button wire:click="removeItem({{ $item->id }})"
                                class="text-muted hover:text-red-500 transition-colors"
                                aria-label="Remove item">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                        <span class="ml-auto font-bold text-dark-text text-sm">KES {{ number_format($item->subtotal(), 0) }}</span>
                    </div>
                </div>

                {{-- Desktop: qty controls --}}
                <div class="hidden sm:flex col-span-3 items-center justify-center">
                    <div class="flex items-center border border-border rounded-xl overflow-hidden">
                        <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})"
                                class="w-9 h-9 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors text-lg leading-none"
                                aria-label="Decrease quantity">−</button>
                        <span class="w-10 text-center text-sm font-semibold" aria-label="Quantity: {{ $item->quantity }}">{{ $item->quantity }}</span>
                        <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                class="w-9 h-9 flex items-center justify-center text-muted hover:text-brand hover:bg-surface transition-colors text-lg leading-none"
                                aria-label="Increase quantity">+</button>
                    </div>
                </div>

                {{-- Desktop: subtotal + remove --}}
                <div class="hidden sm:flex col-span-3 items-center justify-end gap-3">
                    <p class="font-bold text-dark-text">KES {{ number_format($item->subtotal(), 0) }}</p>
                    <button wire:click="removeItem({{ $item->id }})"
                            class="text-muted hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100"
                            aria-label="Remove {{ $item->product->name }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>

            </div>
            @endforeach

            {{-- Continue shopping --}}
            <div class="pt-2">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm text-muted hover:text-brand transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Continue Shopping
                </a>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-white border border-border rounded-2xl p-6 sticky top-20">
                <h2 class="font-bold text-dark-text text-base mb-5">Order Summary</h2>

                {{-- Item breakdown --}}
                <div class="space-y-2 mb-4">
                    @foreach($cart->items as $item)
                    <div class="flex justify-between text-xs text-muted">
                        <span class="truncate pr-2">{{ $item->product->name }} × {{ $item->quantity }}</span>
                        <span class="flex-shrink-0">KES {{ number_format($item->subtotal(), 0) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-border pt-3 space-y-2 mb-4">
                    <div class="flex justify-between text-sm text-muted">
                        <span>Subtotal</span>
                        <span>KES {{ number_format($total, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-muted">
                        <span>Shipping</span>
                        <span class="text-xs text-right leading-tight">Quoted after<br>payment</span>
                    </div>
                </div>

                <div class="border-t border-border pt-3 mb-5">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-dark-text">Total</span>
                        <span class="font-extrabold text-accent text-lg">KES {{ number_format($total, 0) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}"
                   onclick="dataLayer.push({ecommerce:null}); dataLayer.push({event:'begin_checkout', ecommerce:{currency:'KES', value:{{ $total }}, items: {!! $cart->items->map(fn($i) => $i->product->toGa4Item($i->quantity))->toJson() !!}}});"
                   class="flex items-center justify-center gap-2 w-full bg-accent hover:bg-accent-dark text-white font-bold py-3.5 rounded-xl text-sm transition-colors focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                    Proceed to Checkout
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                {{-- Payment logos --}}
                <div class="mt-4 flex flex-wrap items-center justify-center gap-1.5">
                    <div class="flex items-center gap-1 rounded px-2 py-1" style="background:#00A651">
                        <span class="text-white font-black text-[10px] tracking-wide">M-PESA</span>
                    </div>
                    <div class="rounded px-2 py-1" style="background:#1434CB">
                        <span class="text-white font-black text-xs italic tracking-widest" style="font-family:serif">VISA</span>
                    </div>
                    <div class="flex items-center gap-1 bg-white border border-border rounded px-2 py-1">
                        <div class="relative flex items-center" style="width:26px;height:16px">
                            <div class="absolute left-0 w-4 h-4 rounded-full" style="background:#EB001B;opacity:0.95"></div>
                            <div class="absolute right-0 w-4 h-4 rounded-full" style="background:#F79E1B;opacity:0.95"></div>
                        </div>
                    </div>
                    <div class="rounded px-2 py-1" style="background:#E40000">
                        <span class="text-white font-bold text-[10px] tracking-wide">Airtel</span>
                    </div>
                </div>

                {{-- Trust signals --}}
                <div class="mt-5 space-y-2.5 border-t border-border pt-4">
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <svg class="w-4 h-4 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Secure checkout via PesaPal
                    </div>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Genuine products with warranty
                    </div>
                    <div class="flex items-center gap-2 text-xs text-muted">
                        <svg class="w-4 h-4 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Need help? <a href="{{ route('contact') }}" class="text-brand hover:underline ml-1">Contact us</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
    @endif
</div>
