@extends('layouts.app')
@section('title', 'Order '.$order->reference.' | Waterlift Energy')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('account.dashboard') }}" class="text-muted hover:text-brand text-sm">My Account</a>
        <span class="text-border">/</span>
        <a href="{{ route('account.orders') }}" class="text-muted hover:text-brand text-sm">My Orders</a>
        <span class="text-border">/</span>
        <span class="text-sm font-mono text-dark-text">{{ $order->reference }}</span>
    </div>

    {{-- Status Progress --}}
    @php
        $stages = ['pending', 'paid', 'processing', 'shipped', 'delivered'];
        $activeStages = ['cancelled', 'refunded'];
        $currentIdx = array_search($order->status, $stages);
        $isCancelled = in_array($order->status, $activeStages);
    @endphp

    <div class="bg-white border border-border rounded-xl p-6 mb-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-dark-text">Order Status</h2>
            <span class="text-sm font-medium capitalize px-3 py-1 rounded-full
                {{ $isCancelled ? 'bg-red-50 text-red-600' : 'bg-success/10 text-success' }}">
                {{ $order->status }}
            </span>
        </div>

        @if(!$isCancelled)
        <div class="relative">
            {{-- Track bar --}}
            <div class="flex items-center justify-between mb-2">
                @foreach($stages as $i => $stage)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold border-2 transition-colors
                        {{ $currentIdx !== false && $i <= $currentIdx ? 'bg-brand border-brand text-white' : 'bg-white border-border text-muted' }}">
                        @if($currentIdx !== false && $i < $currentIdx)
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-5.121-5.121a1 1 0 011.414-1.414L8.414 12.172l6.879-6.879a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        @else
                        {{ $i + 1 }}
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            {{-- Connecting lines --}}
            <div class="absolute top-3.5 left-0 right-0 flex px-[14px]" aria-hidden="true">
                @foreach(array_slice($stages, 0, -1) as $i => $stage)
                <div class="flex-1 h-0.5 {{ $currentIdx !== false && $i < $currentIdx ? 'bg-brand' : 'bg-border' }}"></div>
                @endforeach
            </div>
            <div class="flex justify-between mt-1 px-0">
                @foreach($stages as $stage)
                <span class="text-xs text-center flex-1 capitalize {{ $order->status === $stage ? 'text-brand font-semibold' : 'text-muted' }}">
                    {{ $stage }}
                </span>
                @endforeach
            </div>
        </div>
        @else
        <p class="text-sm text-muted">This order has been {{ $order->status }}.</p>
        @endif

        <p class="text-xs text-muted mt-4">Placed on {{ $order->created_at->format('d M Y \a\t H:i') }}</p>
    </div>

    {{-- Items --}}
    <div class="bg-white border border-border rounded-xl overflow-hidden mb-5">
        <div class="px-5 py-4 border-b border-border">
            <h2 class="font-semibold text-dark-text">Items Ordered</h2>
        </div>
        <table class="w-full text-sm">
            <tbody class="divide-y divide-border">
                @foreach($order->items as $item)
                <tr>
                    <td class="px-5 py-3">
                        <p class="font-medium">{{ $item->product_name }}</p>
                        <p class="text-xs text-muted font-mono">{{ $item->product_sku }}</p>
                    </td>
                    <td class="px-5 py-3 text-muted text-right whitespace-nowrap">× {{ $item->quantity }}</td>
                    <td class="px-5 py-3 font-semibold text-right whitespace-nowrap">KES {{ number_format($item->subtotal, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-surface border-t border-border">
                @if($order->shipping_cost > 0)
                <tr>
                    <td colspan="2" class="px-5 py-2 text-right text-muted text-sm">Shipping</td>
                    <td class="px-5 py-2 text-right text-sm">KES {{ number_format($order->shipping_cost, 0) }}</td>
                </tr>
                @endif
                <tr>
                    <td colspan="2" class="px-5 py-3 text-right font-bold text-dark-text">Total</td>
                    <td class="px-5 py-3 text-right font-bold text-accent">KES {{ number_format($order->total, 0) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- Shipping address --}}
    @if($order->shipping_address)
    @php $addr = $order->shipping_address; @endphp
    <div class="bg-white border border-border rounded-xl p-5 mb-5">
        <h2 class="font-semibold text-dark-text mb-3">Delivery Address</h2>
        <p class="text-sm text-dark-text">{{ $order->customer_name }}</p>
        <p class="text-sm text-muted">{{ $addr['address'] ?? '' }}</p>
        <p class="text-sm text-muted">{{ $addr['city'] ?? '' }}@if(!empty($addr['county'])), {{ $addr['county'] }}@endif</p>
        <p class="text-sm text-muted">{{ $order->customer_phone }}</p>
    </div>
    @endif

    {{-- Installation info --}}
    @if($order->installation_requested)
    <div class="bg-brand/5 border border-brand/20 rounded-xl p-5 mb-5">
        <div class="flex items-center gap-2 mb-1">
            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p class="text-sm font-semibold text-brand">Installation Service Requested</p>
        </div>
        <p class="text-xs text-muted">Our team will contact you to arrange installation. {{ $order->installation_notes ? 'Your notes: ' . $order->installation_notes : '' }}</p>
    </div>
    @endif

    <div class="flex items-center justify-between">
        <a href="{{ route('account.orders') }}" class="text-sm text-accent hover:underline">← Back to Orders</a>
        @if(in_array($order->status, ['paid', 'processing', 'shipped', 'delivered']))
        <a href="{{ route('account.order-invoice', $order) }}"
           target="_blank"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand hover:text-brand-dark border border-brand/30 rounded-lg px-4 py-2 hover:bg-brand/5 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
            </svg>
            Download Invoice
        </a>
        @endif
    </div>

</div>
@endsection
