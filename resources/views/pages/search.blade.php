@extends('layouts.app')

@section('title', $query ? 'Search results for "' . $query . '" | Waterlift Energy' : 'Search | Waterlift Energy')
@section('meta_description', 'Search products at Waterlift Energy — elevated towers, solar water heaters, heatpumps and booster pumps.')
@section('canonical', route('search') . ($query ? '?q=' . urlencode($query) : ''))

@section('content')
<div class="bg-[#F5F5F5] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Search bar --}}
        <div class="mb-8">
            <form action="{{ route('search') }}" method="GET" class="flex gap-2 max-w-2xl">
                <div class="relative flex-1">
                    <input type="search" name="q" value="{{ $query }}" autofocus
                           placeholder="Search products…"
                           class="w-full pl-10 pr-4 py-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand bg-white shadow-sm">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit"
                        class="bg-brand text-white font-semibold px-5 py-3 rounded-xl text-sm hover:bg-brand/90 transition-colors">
                    Search
                </button>
            </form>
        </div>

        @if(!$query)
        <div class="text-center py-20 text-muted">
            <svg class="w-12 h-12 mx-auto mb-4 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <p class="text-base font-medium text-dark-text mb-1">What are you looking for?</p>
            <p class="text-sm">Try searching by product name, brand, or category.</p>
        </div>

        @elseif($results->isEmpty())
        <div class="text-center py-20">
            <svg class="w-12 h-12 mx-auto mb-4 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-base font-semibold text-dark-text mb-1">No results for "{{ $query }}"</p>
            <p class="text-sm text-muted mb-6">Try a different search term or browse by category.</p>
            <a href="{{ route('products.index') }}"
               class="inline-block bg-brand text-white font-semibold text-sm px-6 py-2.5 rounded-xl hover:bg-brand/90 transition-colors">
                Browse All Products
            </a>
        </div>

        @else
        <div class="mb-5 flex items-center justify-between">
            <p class="text-sm text-muted">
                <span class="font-semibold text-dark-text">{{ $results->total() }}</span>
                {{ Str::plural('result', $results->total()) }} for "<span class="text-brand font-medium">{{ $query }}</span>"
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-px bg-[#EFEFEF] rounded-xl overflow-hidden shadow-sm">
            @foreach($results as $product)
            <x-product-card :product="$product" />
            @endforeach
        </div>

        @if($results->hasPages())
        <div class="mt-8">
            {{ $results->links() }}
        </div>
        @endif
        @endif

    </div>
</div>
@endsection
