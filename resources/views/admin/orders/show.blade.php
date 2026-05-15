@extends('layouts.admin')
@section('title', 'Order: '.$order->reference)
@section('page-title', 'Order Detail')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Line items --}}
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-border overflow-hidden">
            <div class="px-5 py-4 border-b border-border">
                <h2 class="font-semibold text-dark-text">Items Ordered</h2>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-surface border-b border-border">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-muted">Product</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">SKU</th>
                        <th class="text-right px-5 py-3 font-medium text-muted">Price</th>
                        <th class="text-right px-5 py-3 font-medium text-muted">Qty</th>
                        <th class="text-right px-5 py-3 font-medium text-muted">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($order->items as $item)
                    <tr>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($item->product && $item->product->primary_image_path)
                                <img src="{{ Storage::url($item->product->primary_image_path) }}"
                                     alt="{{ $item->product_name }}"
                                     class="w-12 h-12 object-cover rounded-lg border border-border flex-shrink-0">
                                @else
                                <div class="w-12 h-12 bg-brand/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-brand font-bold text-xs">WE</span>
                                </div>
                                @endif
                                <span class="font-medium">{{ $item->product_name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 font-mono text-xs text-muted">{{ $item->product_sku }}</td>
                        <td class="px-5 py-3 text-right text-muted">KES {{ number_format($item->unit_price) }}</td>
                        <td class="px-5 py-3 text-right text-muted">{{ $item->quantity }}</td>
                        <td class="px-5 py-3 text-right font-semibold">KES {{ number_format($item->subtotal) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t border-border bg-surface">
                    <tr>
                        <td colspan="4" class="px-5 py-3 text-right font-medium text-muted">Subtotal</td>
                        <td class="px-5 py-3 text-right font-semibold">KES {{ number_format($order->subtotal) }}</td>
                    </tr>
                    @if($order->shipping_cost > 0)
                    <tr>
                        <td colspan="4" class="px-5 py-2 text-right text-muted">Shipping</td>
                        <td class="px-5 py-2 text-right">KES {{ number_format($order->shipping_cost) }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="4" class="px-5 py-3 text-right font-bold text-dark-text">Total</td>
                        <td class="px-5 py-3 text-right font-bold text-accent text-lg">KES {{ number_format($order->total) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Customer & Shipping --}}
        <div class="bg-white rounded-xl border border-border p-5">
            <h2 class="font-semibold text-dark-text mb-4">Customer & Shipping</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-muted text-xs mb-1">Name</p>
                    <p class="font-medium">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-muted text-xs mb-1">Email</p>
                    <p>{{ $order->customer_email }}</p>
                </div>
                <div>
                    <p class="text-muted text-xs mb-1">Phone</p>
                    <p>{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-muted text-xs mb-1">Address</p>
                    @if($order->shipping_address)
                    @php $addr = $order->shipping_address; @endphp
                    <p>{{ $addr['address'] ?? '' }}, {{ $addr['city'] ?? '' }}</p>
                    <p class="text-muted">{{ $addr['county'] ?? '' }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Installation service --}}
        @if($order->installation_requested)
        <div class="bg-brand/5 border border-brand/20 rounded-xl p-5">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-4 h-4 text-brand flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <h2 class="font-semibold text-brand">Installation Service Requested</h2>
            </div>
            @if($order->installation_notes)
            <p class="text-sm text-muted"><span class="font-medium text-dark-text">Customer notes:</span> {{ $order->installation_notes }}</p>
            @else
            <p class="text-sm text-muted">No additional notes provided. Contact the customer to arrange installation.</p>
            @endif
        </div>
        @endif

        {{-- PesaPal info --}}
        <div class="bg-white rounded-xl border border-border p-5">
            <h2 class="font-semibold text-dark-text mb-3">Payment</h2>
            <div class="text-sm space-y-2">
                <div class="flex gap-4">
                    <span class="text-muted w-40">PesaPal Tracking ID</span>
                    <span class="font-mono text-xs">{{ $order->pesapal_order_tracking_id ?: '—' }}</span>
                </div>
                <div class="flex gap-4">
                    <span class="text-muted w-40">Merchant Reference</span>
                    <span class="font-mono text-xs">{{ $order->pesapal_merchant_reference ?: '—' }}</span>
                </div>
                <div class="flex gap-4">
                    <span class="text-muted w-40">GA4 Purchase Sent</span>
                    <span class="{{ $order->ga4_purchase_sent ? 'text-success' : 'text-muted' }}">
                        {{ $order->ga4_purchase_sent ? 'Yes' : 'No' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar: status + notes --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-border p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-dark-text">Status</h2>
                @include('admin.partials.status-badge', ['status' => $order->status])
            </div>
            <p class="text-xs text-muted mb-1">Reference: <span class="font-mono">{{ $order->reference }}</span></p>
            <p class="text-xs text-muted mb-4">Placed: {{ $order->created_at->format('d M Y H:i') }}</p>

            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Update Status</label>
                    <select name="status" class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                        @foreach(['pending','paid','processing','shipped','delivered','cancelled','refunded'] as $s)
                        <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Internal Notes</label>
                    <textarea name="internal_notes" rows="3"
                        class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none">{{ $order->internal_notes }}</textarea>
                </div>
                <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2 rounded-lg text-sm">
                    Save Changes
                </button>
            </form>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="block text-center text-sm text-muted hover:text-brand">← Back to Orders</a>
    </div>

</div>
@endsection
