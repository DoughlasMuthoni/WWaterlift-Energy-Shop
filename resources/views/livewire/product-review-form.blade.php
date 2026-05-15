<div>
    @if($submitted)
    <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-center">
        <svg class="w-8 h-8 text-success mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="font-semibold text-dark-text mb-1">Thank you for your review!</p>
        <p class="text-sm text-muted">It will appear after moderation.</p>
    </div>
    @else
    <form wire:submit="submit" class="space-y-4">

        {{-- Star rating --}}
        <div>
            <label class="block text-sm font-semibold text-dark-text mb-2">Your Rating <span class="text-red-500">*</span></label>
            <div class="flex gap-1" x-data="{ hover: 0 }">
                @for($i = 1; $i <= 5; $i++)
                <button type="button"
                        @mouseenter="hover = {{ $i }}"
                        @mouseleave="hover = 0"
                        wire:click="$set('rating', {{ $i }})"
                        class="focus:outline-none transition-transform hover:scale-110">
                    <svg class="w-8 h-8 transition-colors"
                         :class="(hover || {{ $rating }}) >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </button>
                @endfor
            </div>
            @error('rating') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Name + Email --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Name <span class="text-red-500">*</span></label>
                <input wire:model="reviewer_name" type="text"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand"
                       placeholder="Your name">
                @error('reviewer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Email <span class="text-red-500">*</span></label>
                <input wire:model="reviewer_email" type="email"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand"
                       placeholder="your@email.com">
                @error('reviewer_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Title --}}
        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Review Title</label>
            <input wire:model="title" type="text"
                   class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand"
                   placeholder="Summarise your experience (optional)">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Body --}}
        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Review <span class="text-red-500">*</span></label>
            <textarea wire:model="body" rows="4"
                      class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand resize-none"
                      placeholder="What did you think of this product?"></textarea>
            @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
                wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 bg-brand text-white font-semibold text-sm px-6 py-2.5 rounded-lg hover:bg-brand/90 transition-colors disabled:opacity-60">
            <span wire:loading.remove>Submit Review</span>
            <span wire:loading class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Submitting…
            </span>
        </button>

    </form>
    @endif
</div>
