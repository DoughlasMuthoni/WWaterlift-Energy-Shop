@extends('layouts.app')
@section('title', 'Track Your Order | Waterlift Energy')
@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-dark-text mb-2">Track Your Order</h1>
    <p class="text-muted mb-8">Enter your order reference and email address to check your order status.</p>

    <form method="POST" action="{{ route('orders.track.post') }}" class="space-y-4 mb-8">
        @csrf
        <div>
            <label for="reference" class="block text-sm font-medium text-dark-text mb-1">Order Reference *</label>
            <input id="reference" name="reference" type="text" placeholder="WE-..." value="{{ old('reference') }}" required class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            @error('reference') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-dark-text mb-1">Email Address *</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3 rounded-lg transition-colors">
            Track Order
        </button>
    </form>

    @if(request()->isMethod('post') && $order === null)
    <p class="text-red-500 text-sm">No order found with those details. Please check your reference and email.</p>
    @endif

    @if($order)
    <div class="bg-surface rounded-xl p-6">
        <div class="flex justify-between mb-3">
            <span class="text-sm text-muted">Reference</span>
            <span class="font-mono font-bold text-brand">{{ $order->reference }}</span>
        </div>
        <div class="flex justify-between mb-4">
            <span class="text-sm text-muted">Total</span>
            <span class="font-bold">KES {{ number_format($order->total, 0) }}</span>
        </div>
        <div class="mb-6">
            <h3 class="text-sm font-medium text-dark-text mb-3">Order Progress</h3>
            @php $stages = ['pending','paid','processing','shipped','delivered']; $current = array_search($order->status, $stages); @endphp
            <div class="flex items-center gap-1">
                @foreach($stages as $i => $stage)
                <div class="flex-1 h-2 rounded-full {{ $i <= $current ? 'bg-brand' : 'bg-border' }}"></div>
                @endforeach
            </div>
            <div class="flex justify-between mt-1 text-xs text-muted">
                @foreach($stages as $stage)
                <span class="capitalize">{{ $stage }}</span>
                @endforeach
            </div>
        </div>
        <div class="space-y-2">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <span class="text-dark-text">{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span>KES {{ number_format($item->subtotal, 0) }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
