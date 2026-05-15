<div>
    {{-- Mobile filter toggle --}}
    <div class="lg:hidden mb-4 flex items-center justify-between">
        <p class="text-sm text-muted">{{ $products->total() }} products</p>
        <button wire:click="$toggle('filterOpen')"
                class="flex items-center gap-2 border border-border rounded-lg px-3 py-2 text-sm font-medium hover:border-brand transition-colors focus-visible:ring-2 focus-visible:ring-brand">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            Filters @if($hasFilters) <span class="bg-brand text-white rounded-full w-2 h-2 inline-block"></span> @endif
        </button>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Sidebar: always on desktop, toggled on mobile via Livewire --}}
        <aside class="lg:w-56 flex-shrink-0 {{ $filterOpen ? '' : 'hidden lg:block' }}"
               wire:key="filter-sidebar">

            <div class="bg-white border border-border rounded-xl p-5 space-y-6">

                {{-- Category --}}
                <div>
                    <h3 class="font-semibold text-sm text-dark-text mb-3">Category</h3>
                    <div class="space-y-2">
                        @foreach($categories as $cat)
                        <label class="flex items-center gap-2 text-sm cursor-pointer group">
                            <input type="checkbox"
                                   wire:click.prevent="toggleCategory('{{ $cat->slug }}')"
                                   @checked($category === $cat->slug)
                                   class="accent-brand rounded w-4 h-4 flex-shrink-0"
                                   aria-label="{{ $cat->name }}">
                            <span class="{{ $category === $cat->slug ? 'text-brand font-medium' : 'text-muted group-hover:text-dark-text' }} transition-colors">
                                {{ $cat->name }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Price Range --}}
                <div>
                    <h3 class="font-semibold text-sm text-dark-text mb-3">Price (KES)</h3>
                    <div class="flex items-center gap-2">
                        <input type="number" wire:model.live.debounce.600ms="minPrice"
                               placeholder="Min" min="0"
                               class="w-full border border-border rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               aria-label="Minimum price">
                        <span class="text-muted text-xs flex-shrink-0">–</span>
                        <input type="number" wire:model.live.debounce.600ms="maxPrice"
                               placeholder="Max" min="0"
                               class="w-full border border-border rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                               aria-label="Maximum price">
                    </div>
                </div>

                {{-- Availability --}}
                <div>
                    <h3 class="font-semibold text-sm text-dark-text mb-3">Availability</h3>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" wire:model.live="availability" value=""
                                   class="accent-brand" aria-label="Any availability">
                            <span class="{{ $availability === '' ? 'text-brand font-medium' : 'text-muted' }}">Any</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" wire:model.live="availability" value="in_stock"
                                   class="accent-brand" aria-label="In Stock">
                            <span class="{{ $availability === 'in_stock' ? 'text-brand font-medium' : 'text-muted' }}">In Stock</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm cursor-pointer">
                            <input type="radio" wire:model.live="availability" value="made_to_order"
                                   class="accent-brand" aria-label="Made to Order">
                            <span class="{{ $availability === 'made_to_order' ? 'text-brand font-medium' : 'text-muted' }}">Made to Order</span>
                        </label>
                    </div>
                </div>

                {{-- Clear filters --}}
                @if($hasFilters)
                <button wire:click="clearFilters"
                        class="w-full text-sm text-accent hover:underline text-left focus-visible:ring-2 focus-visible:ring-brand rounded">
                    Clear all filters
                </button>
                @endif
            </div>
        </aside>

        {{-- Product grid --}}
        <div class="flex-1 min-w-0">

            {{-- Rotating banner (images managed from Admin → Banners) --}}
            @if(count($bannerUrls) > 0)
            <div x-data="{ active: 0, init() { setInterval(() => this.active = (this.active + 1) % {{ count($bannerUrls) }}, 4000) } }"
                 class="relative rounded-xl overflow-hidden mb-5 shadow-sm" style="height:148px">

                @foreach($bannerUrls as $idx => $src)
                <div x-show="active === {{ $idx }}"
                     x-transition:enter="transition-opacity duration-700 ease-in-out"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-700 ease-in-out"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0"
                     style="{{ $idx === 0 ? '' : 'display:none' }}">
                    <img src="{{ $src }}" alt="Banner {{ $idx + 1 }}"
                         class="w-full h-full object-cover"
                         {{ $idx === 0 ? '' : 'loading="lazy"' }}>
                </div>
                @endforeach

                {{-- Dot indicators --}}
                @if(count($bannerUrls) > 1)
                <div class="absolute bottom-2.5 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                    @foreach($bannerUrls as $idx => $src)
                    <button @click="active = {{ $idx }}"
                            :class="active === {{ $idx }} ? 'bg-white w-4' : 'bg-white/50 w-2'"
                            class="h-2 rounded-full transition-all duration-300"
                            aria-label="Go to banner {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
                @endif
            </div>
            @endif

            {{-- Sort + count bar --}}
            <div class="hidden lg:flex items-center justify-between mb-5">
                <p class="text-sm text-muted">
                    <span wire:loading class="text-brand">Updating...</span>
                    <span wire:loading.remove>{{ $products->total() }} products</span>
                </p>
                <div class="flex items-center gap-2">
                    <label for="sort-select" class="text-sm text-muted">Sort:</label>
                    <select id="sort-select" wire:model.live="sort"
                            class="border border-border rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                        <option value="relevance">Relevance</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="newest">Newest</option>
                    </select>
                </div>
            </div>

            {{-- Mobile sort --}}
            <div class="lg:hidden mb-4">
                <select wire:model.live="sort"
                        class="w-full border border-border rounded-lg px-2.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                    <option value="relevance">Sort: Relevance</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="newest">Newest First</option>
                </select>
            </div>

            {{-- Loading overlay --}}
            <div wire:loading.delay class="relative">
                <div class="absolute inset-0 bg-white/70 z-10 flex items-center justify-center rounded-xl">
                    <div class="w-8 h-8 border-4 border-brand border-t-transparent rounded-full animate-spin"></div>
                </div>
            </div>

            @if($products->isEmpty())
            <div class="text-center py-20 text-muted">
                <svg class="w-12 h-12 mx-auto mb-3 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-medium">No products found</p>
                <button wire:click="clearFilters" class="text-accent hover:underline mt-2 text-sm">
                    Clear filters
                </button>
            </div>
            @else
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4" wire:loading.class="opacity-50">
                @foreach($products as $product)
                <div wire:key="product-{{ $product->id }}">
                    <x-product-card :product="$product" />
                </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @endif

        </div>
    </div>
</div>
