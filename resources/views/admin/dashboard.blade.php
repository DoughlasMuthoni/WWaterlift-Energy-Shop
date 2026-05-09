@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats grid --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach([
        ['label' => 'Orders Today',   'value' => $stats['orders_today'],  'color' => 'text-brand'],
        ['label' => 'Orders This Week','value' => $stats['orders_week'],   'color' => 'text-brand'],
        ['label' => 'Orders This Month','value' => $stats['orders_month'], 'color' => 'text-brand'],
        ['label' => 'Revenue (Month)', 'value' => 'KES '.number_format($stats['revenue_month']), 'color' => 'text-success'],
        ['label' => 'Out of Stock',    'value' => $stats['low_stock'],     'color' => 'text-red-600'],
        ['label' => 'Unread Contacts', 'value' => $stats['unread_contacts'],'color' => 'text-accent'],
    ] as $stat)
    <div class="bg-white rounded-xl border border-border p-5">
        <p class="text-xs text-muted uppercase tracking-wide mb-1">{{ $stat['label'] }}</p>
        <p class="text-2xl font-bold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>

{{-- Recent Orders --}}
<div class="bg-white rounded-xl border border-border overflow-hidden">
    <div class="px-5 py-4 border-b border-border flex items-center justify-between">
        <h2 class="font-semibold text-dark-text">Recent Orders</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-accent hover:underline">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-surface">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-muted">Reference</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Customer</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Total</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Status</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Date</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($recentOrders as $order)
                <tr class="hover:bg-surface/50">
                    <td class="px-5 py-3 font-mono text-xs">{{ $order->reference }}</td>
                    <td class="px-5 py-3">
                        <p class="font-medium">{{ $order->customer_name }}</p>
                        <p class="text-xs text-muted">{{ $order->customer_email }}</p>
                    </td>
                    <td class="px-5 py-3 font-semibold">KES {{ number_format($order->total) }}</td>
                    <td class="px-5 py-3">
                        @include('admin.partials.status-badge', ['status' => $order->status])
                    </td>
                    <td class="px-5 py-3 text-muted text-xs">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-accent text-xs hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-muted">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
