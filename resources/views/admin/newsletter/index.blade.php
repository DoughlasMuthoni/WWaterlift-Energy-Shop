@extends('layouts.admin')
@section('title', 'Newsletter')
@section('page-title', 'Newsletter Subscribers')

@section('content')

<div class="flex items-center justify-between mb-5">
    <p class="text-muted text-sm">{{ $total }} active subscribers</p>
    <a href="{{ route('admin.newsletter.export') }}" class="bg-brand text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-brand-dark">
        Export CSV
    </a>
</div>

<div class="bg-white rounded-xl border border-border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-surface border-b border-border">
            <tr>
                <th class="text-left px-5 py-3 font-medium text-muted">Email</th>
                <th class="text-left px-5 py-3 font-medium text-muted">Subscribed</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @forelse($subscribers as $sub)
            <tr class="hover:bg-surface/50">
                <td class="px-5 py-3">{{ $sub->email }}</td>
                <td class="px-5 py-3 text-muted text-xs">{{ $sub->subscribed_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="2" class="px-5 py-10 text-center text-muted">No subscribers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $subscribers->links() }}</div>

@endsection
