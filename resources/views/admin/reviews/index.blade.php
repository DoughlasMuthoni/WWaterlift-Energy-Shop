@extends('layouts.admin')

@section('title', 'Reviews')
@section('page-title', 'Product Reviews')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.reviews.index') }}"
           class="text-sm px-3 py-1.5 rounded-lg {{ !request('filter') ? 'bg-brand text-white' : 'bg-white border border-border text-dark-text hover:bg-surface' }}">
            All
        </a>
        <a href="{{ route('admin.reviews.index', ['filter' => 'pending']) }}"
           class="text-sm px-3 py-1.5 rounded-lg flex items-center gap-1.5 {{ request('filter') === 'pending' ? 'bg-brand text-white' : 'bg-white border border-border text-dark-text hover:bg-surface' }}">
            Pending
            @if($pendingCount > 0)
            <span class="inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold rounded-full {{ request('filter') === 'pending' ? 'bg-white text-brand' : 'bg-accent text-white' }}">{{ $pendingCount }}</span>
            @endif
        </a>
        <a href="{{ route('admin.reviews.index', ['filter' => 'approved']) }}"
           class="text-sm px-3 py-1.5 rounded-lg {{ request('filter') === 'approved' ? 'bg-brand text-white' : 'bg-white border border-border text-dark-text hover:bg-surface' }}">
            Approved
        </a>
    </div>
</div>

@if($reviews->isEmpty())
<div class="bg-white rounded-xl border border-border p-12 text-center">
    <p class="text-muted text-sm">No reviews found.</p>
</div>
@else
<div class="space-y-3">
    @foreach($reviews as $review)
    <div class="bg-white rounded-xl border border-border p-5">
        <div class="flex flex-col sm:flex-row sm:items-start gap-4">

            {{-- Stars + meta --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    {{-- Stars --}}
                    <div class="flex gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>

                    @if(!$review->is_approved)
                    <span class="text-[10px] font-bold uppercase tracking-wide bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Pending</span>
                    @else
                    <span class="text-[10px] font-bold uppercase tracking-wide bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Approved</span>
                    @endif
                </div>

                @if($review->title)
                <p class="font-semibold text-dark-text text-sm mb-1">{{ $review->title }}</p>
                @endif
                <p class="text-sm text-dark-text leading-relaxed mb-3">{{ $review->body }}</p>

                <div class="flex flex-wrap gap-3 text-xs text-muted">
                    <span>by <strong class="text-dark-text">{{ $review->reviewer_name }}</strong> ({{ $review->reviewer_email }})</span>
                    <span>·</span>
                    <a href="{{ route('products.show', [$review->product->category, $review->product]) }}"
                       target="_blank"
                       class="text-brand hover:underline">{{ $review->product->name }}</a>
                    <span>·</span>
                    <span>{{ $review->created_at->format('d M Y') }}</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex sm:flex-col gap-2 flex-shrink-0">
                @if(!$review->is_approved)
                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                    @csrf @method('PATCH')
                    <button class="w-full text-xs font-semibold bg-success text-white px-4 py-1.5 rounded-lg hover:bg-success/90 transition-colors">
                        Approve
                    </button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                      onsubmit="return confirm('Delete this review?')">
                    @csrf @method('DELETE')
                    <button class="w-full text-xs font-semibold bg-red-50 text-red-600 border border-red-200 px-4 py-1.5 rounded-lg hover:bg-red-100 transition-colors">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
    @endforeach
</div>

<div class="mt-6">
    {{ $reviews->withQueryString()->links() }}
</div>
@endif

@endsection
