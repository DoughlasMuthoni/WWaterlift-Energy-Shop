@extends('layouts.app')
@section('title', 'My Wishlist | Waterlift Energy')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('account.dashboard') }}" class="text-muted hover:text-brand text-sm">My Account</a>
        <span class="text-border">/</span>
        <h1 class="text-xl font-bold text-dark-text">My Wishlist</h1>
        @if($items->isNotEmpty())
        <span class="text-sm text-muted">({{ $items->count() }} {{ Str::plural('item', $items->count()) }})</span>
        @endif
    </div>

    @if($items->isEmpty())
    <div class="bg-white border border-border rounded-xl p-12 text-center">
        <svg class="w-12 h-12 text-border mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <p class="text-dark-text font-semibold mb-1">Your wishlist is empty</p>
        <p class="text-sm text-muted mb-5">Tap the heart icon on any product to save it here.</p>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center gap-2 bg-brand text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-brand-dark transition-colors text-sm">
            Browse Products
        </a>
    </div>
    @else
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($items as $item)
        @if($item->product)
        <div class="relative">
            <x-product-card :product="$item->product" />
        </div>
        @endif
        @endforeach
    </div>
    @endif

</div>
@endsection
