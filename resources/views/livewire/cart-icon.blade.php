<div x-data="{ open: false, count: {{ $count }} }"
     @cart-updated.window="count = $event.detail?.count ?? count"
     @mouseenter="open = true"
     @mouseleave="open = false"
     class="relative inline-flex">

    {{-- Cart icon --}}
    <a href="{{ route('cart.index') }}" class="p-2 text-dark-text hover:text-brand focus-visible:ring-2 focus-visible:ring-brand rounded" aria-label="Cart">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
    </a>

    {{-- Count badge --}}
    <span x-show="count > 0"
          x-text="count > 9 ? '9+' : count"
          style="{{ $count > 0 ? '' : 'display:none' }}"
          class="pointer-events-none absolute top-0.5 right-0.5 bg-accent text-white text-[10px] leading-none rounded-full min-w-[16px] h-4 flex items-center justify-center font-bold px-0.5">
    </span>

    {{-- Mini-cart dropdown --}}
    <div x-show="open && count > 0"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-1"
         style="display:none"
         class="absolute top-full right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl border border-border z-50 p-4"
         @click.stop>

        <p class="text-sm font-semibold text-dark-text mb-3">
            Your Cart ({{ $count }} {{ \Illuminate\Support\Str::plural('item', $count) }})
        </p>

        {{-- Items --}}
        <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
            @forelse($items as $item)
            <div class="flex gap-3 items-start">
                @if($item['image'])
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                     class="w-12 h-12 object-cover rounded-lg flex-shrink-0 bg-surface">
                @else
                <div class="w-12 h-12 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                    <span class="text-brand text-xs font-bold">WE</span>
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <a href="{{ $item['url'] }}"
                       class="text-sm font-medium text-dark-text hover:text-brand line-clamp-2 leading-tight block">
                        {{ $item['name'] }}
                    </a>
                    <p class="text-xs text-muted mt-0.5">
                        Qty: {{ $item['qty'] }} &times; KES {{ number_format($item['price'], 2) }}
                    </p>
                </div>
                <span class="text-sm font-semibold text-dark-text flex-shrink-0">
                    KES {{ number_format($item['subtotal'], 2) }}
                </span>
            </div>
            @empty
            <p class="text-sm text-muted text-center py-4">Your cart is empty</p>
            @endforelse
        </div>

        {{-- Footer with subtotal + actions --}}
        @if(count($items) > 0)
        <div class="border-t border-border pt-3 mt-3">
            <div class="flex justify-between items-center mb-3">
                <span class="text-sm font-semibold text-dark-text">Subtotal</span>
                <span class="text-sm font-bold text-accent">KES {{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('cart.index') }}"
                   class="text-center text-sm font-medium py-2 px-3 rounded-lg border border-border text-dark-text hover:bg-surface transition-colors">
                    View Cart
                </a>
                <a href="{{ route('checkout.index') }}"
                   class="text-center text-sm font-medium py-2 px-3 rounded-lg bg-brand text-white hover:bg-brand/90 transition-colors">
                    Checkout
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
