@extends('layouts.app')
@section('title', 'My Account | Waterlift Energy')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-dark-text mb-6">My Account</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <a href="{{ route('account.orders') }}" class="bg-surface hover:bg-border rounded-xl p-6 border border-border transition-colors">
            <h2 class="font-bold text-dark-text mb-1">My Orders</h2>
            <p class="text-muted text-sm">View your order history and track deliveries.</p>
        </a>
        <a href="{{ route('account.profile') }}" class="bg-surface hover:bg-border rounded-xl p-6 border border-border transition-colors">
            <h2 class="font-bold text-dark-text mb-1">My Profile</h2>
            <p class="text-muted text-sm">Update your name, phone, and saved address.</p>
        </a>
    </div>
</div>
@endsection
