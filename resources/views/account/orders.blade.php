@extends('layouts.app')
@section('title', 'My Orders | Waterlift Energy')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('account.dashboard') }}" class="text-muted hover:text-brand text-sm">My Account</a>
        <span class="text-border">/</span>
        <h1 class="text-xl font-bold text-dark-text">My Orders</h1>
    </div>

    @if($orders->isEmpty())
    <div class="bg-surface rounded-xl border border-border p-10 text-center">
        <p class="text-muted mb-3">You haven't placed any orders yet.</p>
        <a href="{{ route('products.index') }}" class="inline-block bg-brand text-white font-semibold px-6 py-2.5 rounded-lg text-sm hover:bg-brand-dark transition-colors">
            Shop Now →
        </a>
    </div>
    @else
    <div class="space-y-3">
        @foreach($orders as $order)
        <a href="{{ route('account.order-detail', $order->reference) }}"
           class="flex items-center justify-between bg-white border border-border rounded-xl p-5 hover:border-brand transition-colors group">
            <div>
                <p class="font-mono font-bold text-brand text-sm group-hover:underline">{{ $order->reference }}</p>
                <p class="text-xs text-muted mt-0.5">{{ $order->created_at->format('d M Y') }} · {{ $order->items->count() }} item(s)</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-dark-text">KES {{ number_format($order->total, 0) }}</p>
                <span class="text-xs font-medium capitalize px-2 py-0.5 rounded-full
                    {{ match($order->status) {
                        'paid', 'delivered' => 'bg-success/10 text-success',
                        'cancelled', 'refunded' => 'bg-red-50 text-red-600',
                        'shipped' => 'bg-blue-50 text-blue-600',
                        default => 'bg-surface text-muted'
                    } }}">
                    {{ $order->status }}
                </span>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
    @endif

</div>
@endsection
