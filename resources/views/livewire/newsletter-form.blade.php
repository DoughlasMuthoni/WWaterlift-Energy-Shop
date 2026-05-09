<div>
    @if($submitted)
    <p class="text-success font-medium">Thanks for subscribing!</p>
    @else
    <form wire:submit="subscribe" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
        <label for="newsletter-email" class="sr-only">Email address</label>
        <input
            id="newsletter-email"
            type="email"
            wire:model="email"
            placeholder="your@email.com"
            class="flex-1 border border-border rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand focus-visible:ring-2 focus-visible:ring-brand"
            required
            aria-describedby="newsletter-error"
        >
        <button type="submit"
            class="bg-brand hover:bg-brand-dark text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition-colors focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
            Subscribe
        </button>
    </form>
    @error('email')
    <p id="newsletter-error" class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
    @endif
</div>
