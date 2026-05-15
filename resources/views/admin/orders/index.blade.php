@extends('layouts.admin')
@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')

{{-- Filters --}}
<form method="GET" class="flex flex-wrap gap-2 mb-5">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference, name, email..."
        class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand w-56">
    <select name="status" class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        <option value="">All Statuses</option>
        @foreach(['pending','paid','processing','shipped','delivered','cancelled','refunded'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
    <input type="date" name="to" value="{{ request('to') }}" class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
    <button type="submit" class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-dark">Filter</button>
    @if(request()->hasAny(['search','status','from','to']))
    <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 text-sm text-muted hover:text-dark-text border border-border rounded-lg">Clear</a>
    @endif
    <a href="{{ route('admin.orders.export', request()->query()) }}"
       class="ml-auto flex items-center gap-1.5 bg-white border border-border text-dark-text px-4 py-2 rounded-lg text-sm font-medium hover:bg-surface transition-colors">
        <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
        </svg>
        Export CSV
    </a>
</form>

<div class="bg-white rounded-xl border border-border overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-surface border-b border-border">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-muted">Reference</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Customer</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Items</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Total</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Status</th>
                    <th class="text-left px-5 py-3 font-medium text-muted">Date</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($orders as $order)
                <tr class="hover:bg-surface/50">
                    <td class="px-5 py-3 font-mono text-xs">{{ $order->reference }}</td>
                    <td class="px-5 py-3">
                        <p class="font-medium">{{ $order->customer_name }}</p>
                        <p class="text-xs text-muted">{{ $order->customer_email }}</p>
                    </td>
                    <td class="px-5 py-3 text-muted">{{ $order->items->count() }}</td>
                    <td class="px-5 py-3 font-semibold">KES {{ number_format($order->total) }}</td>
                    <td class="px-5 py-3">
                        @include('admin.partials.status-badge', ['status' => $order->status])
                    </td>
                    <td class="px-5 py-3 text-muted text-xs">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-accent text-xs hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-muted">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $orders->links() }}</div>

@endsection
