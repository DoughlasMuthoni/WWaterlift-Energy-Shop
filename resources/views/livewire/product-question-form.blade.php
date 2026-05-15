<div>
    @if($submitted)
    <div class="bg-success/10 border border-success/30 rounded-xl p-4 text-center">
        <svg class="w-8 h-8 text-success mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm font-semibold text-success">Question submitted!</p>
        <p class="text-xs text-muted mt-1">We'll post the answer publicly once reviewed.</p>
    </div>
    @else
    <form wire:submit="submit" class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Your Name *</label>
                <input type="text" wire:model="name"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                       placeholder="Jane Doe">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Email Address *</label>
                <input type="email" wire:model="email"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                       placeholder="you@example.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-dark-text mb-1">Your Question *</label>
            <textarea wire:model="question" rows="3"
                      class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none"
                      placeholder="What would you like to know about this product?"></textarea>
            @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit"
                wire:loading.attr="disabled"
                class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2 rounded-lg text-sm transition-colors disabled:opacity-60">
            <span wire:loading.remove>Submit Question</span>
            <span wire:loading>Submitting...</span>
        </button>
    </form>
    @endif
</div>
