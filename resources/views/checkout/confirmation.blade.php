@extends('layouts.app')

@section('title', 'Order Confirmed — ' . $order->reference . ' | Waterlift Energy')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <div class="w-16 h-16 bg-success/10 rounded-full flex items-center justify-center mx-auto mb-5">
        <svg class="w-8 h-8 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>
    <h1 class="text-2xl font-bold text-dark-text mb-2">Order Confirmed!</h1>
    <p class="text-muted mb-1">Thank you, {{ $order->customer_name }}.</p>
    <p class="text-sm text-muted mb-6">A confirmation email has been sent to <strong>{{ $order->customer_email }}</strong>.</p>

    <div class="bg-surface rounded-xl p-6 text-left mb-6">
        <div class="flex justify-between mb-3">
            <span class="text-sm text-muted">Order Reference</span>
            <span class="font-mono font-bold text-brand">{{ $order->reference }}</span>
        </div>
        <div class="flex justify-between mb-3">
            <span class="text-sm text-muted">Status</span>
            <span class="text-success font-medium capitalize">{{ $order->status }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm text-muted">Total Paid</span>
            <span class="font-bold text-dark-text">KES {{ number_format($order->total, 0) }}</span>
        </div>
    </div>

    <div class="bg-white border border-border rounded-xl p-6 text-left mb-6">
        <h2 class="font-semibold text-dark-text mb-3">Items Ordered</h2>
        @foreach($order->items as $item)
        <div class="flex justify-between text-sm py-2 border-b border-border last:border-0">
            <span class="text-dark-text">{{ $item->product_name }} × {{ $item->quantity }}</span>
            <span class="font-medium">KES {{ number_format($item->subtotal, 0) }}</span>
        </div>
        @endforeach
    </div>

    <p class="text-sm text-muted mb-6">Our team will contact you to arrange delivery. Typical lead time is 3–7 business days depending on your location.</p>

    <a href="{{ route('products.index') }}" class="inline-block bg-brand hover:bg-brand-dark text-white font-bold px-8 py-3 rounded-lg transition-colors">
        Continue Shopping
    </a>
</div>
@endsection
