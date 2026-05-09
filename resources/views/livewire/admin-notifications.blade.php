<div class="relative" x-data="{ open: false }" @click.outside="open = false">

    {{-- Bell button --}}
    <button @click="open = !open; $wire.showDropdown = open"
            class="relative p-2 text-muted hover:text-brand transition-colors rounded-lg focus-visible:ring-2 focus-visible:ring-brand"
            aria-label="Notifications">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>

        @if($newOrderCount > 0)
        <span class="absolute -top-0.5 -right-0.5 bg-accent text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold leading-none">
            {{ $newOrderCount > 9 ? '9+' : $newOrderCount }}
        </span>
        @endif
    </button>

    {{-- Dropdown panel --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display:none"
         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-border z-50 overflow-hidden">

        <div class="px-4 py-3 border-b border-border flex items-center justify-between">
            <h3 class="font-semibold text-dark-text text-sm">New Orders</h3>
            @if($newOrderCount > 0)
            <button wire:click="markRead" class="text-xs text-accent hover:underline">Mark all read</button>
            @endif
        </div>

        @if(count($recentNew) > 0)
        <ul class="divide-y divide-border max-h-72 overflow-y-auto">
            @foreach($recentNew as $notif)
            <li class="px-4 py-3 hover:bg-surface/50">
                <a href="{{ route('admin.orders.index') }}" class="block">
                    <div class="flex items-center justify-between mb-0.5">
                        <span class="font-mono text-xs font-semibold text-brand">{{ $notif['reference'] }}</span>
                        <span class="text-xs text-muted">{{ $notif['time'] }}</span>
                    </div>
                    <p class="text-sm text-dark-text">{{ $notif['customer_name'] }}</p>
                    <p class="text-xs text-muted">{{ $notif['total'] }} &middot; <span class="capitalize">{{ $notif['status'] }}</span></p>
                </a>
            </li>
            @endforeach
        </ul>
        @else
        <div class="px-4 py-6 text-center text-muted text-sm">
            No new orders since last check.
        </div>
        @endif

        <div class="px-4 py-2 border-t border-border">
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-accent hover:underline">View all orders →</a>
        </div>
    </div>
</div>
