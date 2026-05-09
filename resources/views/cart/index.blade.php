@extends('layouts.app')

@section('title', 'Your Cart | Waterlift Energy')

@section('datalayer_init')
dataLayer.push({ ecommerce: null });
dataLayer.push({ event: 'view_cart', ecommerce: { currency: 'KES' }});
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-dark-text mb-6">Shopping Cart</h1>
    @livewire('cart-page')
</div>
@endsection
