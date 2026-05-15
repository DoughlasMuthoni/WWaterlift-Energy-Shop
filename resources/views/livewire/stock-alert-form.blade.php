<div class="mt-4 bg-surface border border-border rounded-xl p-4">
    @if($submitted)
    <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-dark-text">You're on the list!</p>
            <p class="text-xs text-muted">We'll email <strong>{{ $email }}</strong> the moment this product is back.</p>
        </div>
    </div>
    @else
    <div class="flex items-start gap-2 mb-3">
        <svg class="w-4 h-4 text-brand flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-dark-text">Get notified when back in stock</p>
            <p class="text-xs text-muted">Enter your email and we'll alert you as soon as it's available.</p>
        </div>
    </div>
    <form wire:submit="subscribe" class="space-y-2">
        <input type="text" wire:model="name"
               class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
               placeholder="Your name (optional)">
        <div class="flex gap-2">
            <div class="flex-1">
                <input type="email" wire:model="email"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                       placeholder="your@email.com" required>
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="bg-brand hover:bg-brand-dark text-white font-semibold px-4 py-2 rounded-lg text-sm transition-colors disabled:opacity-60 whitespace-nowrap">
                <span wire:loading.remove>Notify Me</span>
                <span wire:loading>...</span>
            </button>
        </div>
    </form>
    @endif
</div>
