@extends('layouts.app')

@section('title', 'Checkout | Waterlift Energy')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-dark-text mb-6">Checkout</h1>
    @livewire('checkout-form')
</div>
@endsection
