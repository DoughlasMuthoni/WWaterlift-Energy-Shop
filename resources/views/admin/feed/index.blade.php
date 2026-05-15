@extends('layouts.admin')
@section('title', 'GMC Feed')
@section('page-title', 'Google Merchant Center Feed')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Feed info --}}
    <div class="bg-white rounded-xl border border-border p-6">
        <h2 class="font-semibold text-dark-text mb-4">Feed Status</h2>
        <dl class="space-y-3 text-sm">
            <div>
                <dt class="text-muted text-xs mb-0.5">Feed URL</dt>
                <dd>
                    <a href="{{ route('feed.gmc') }}" target="_blank" class="text-accent hover:underline text-xs break-all">
                        {{ route('feed.gmc') }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-muted text-xs mb-0.5">Products in Feed</dt>
                <dd class="font-semibold text-2xl text-brand">{{ $products->count() }}</dd>
            </div>
            <div>
                <dt class="text-muted text-xs mb-0.5">Last Generated</dt>
                <dd>{{ $lastGenerated ? $lastGenerated->format('d M Y H:i') : 'Never' }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('admin.feed.generate') }}" class="mt-6">
            @csrf
            <button type="submit" class="w-full bg-accent hover:bg-accent-dark text-white font-semibold py-2 rounded-lg text-sm">
                Regenerate Feed Now
            </button>
        </form>
    </div>

    {{-- Product preview --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-border overflow-hidden">
            <div class="px-5 py-4 border-b border-border">
                <h2 class="font-semibold text-dark-text">Products in Feed ({{ $products->count() }} active)</h2>
            </div>
            <div class="overflow-x-auto max-h-96 overflow-y-auto">
                <table class="w-full text-sm">
                    <thead class="bg-surface border-b border-border sticky top-0">
                        <tr>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">SKU</th>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">Name</th>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">Category</th>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">Price (Feed)</th>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">Sale Price</th>
                            <th class="text-left px-4 py-2 font-medium text-muted text-xs">Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($products as $p)
                        <tr class="hover:bg-surface/50">
                            <td class="px-4 py-2 font-mono text-xs text-muted">{{ $p->sku }}</td>
                            <td class="px-4 py-2 text-xs font-medium">{{ $p->name }}</td>
                            <td class="px-4 py-2 text-xs text-muted">{{ $p->category->name }}</td>
                            <td class="px-4 py-2 text-xs">KES {{ number_format($p->compare_at_price ?? $p->price) }}</td>
                            <td class="px-4 py-2 text-xs">
                                @if($p->hasDiscount())
                                <span class="text-red-600 font-medium">KES {{ number_format($p->price) }}</span>
                                @else
                                <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-xs">{{ str_replace('_', ' ', $p->stock_status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
