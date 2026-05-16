@extends('layouts.app')
@section('title', 'Blog & Resources | Waterlift Energy')
@section('meta_description', 'Tips, guides, and insights on water and energy solutions from the Waterlift Energy team in Kenya.')

@section('content')

{{-- Page header --}}
<div class="bg-brand py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Resources & Guides</p>
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-3">Blog & Articles</h1>
        <p class="text-white/70 text-sm max-w-xl leading-relaxed">Expert guides on water towers, solar heaters, heatpumps, and pumps — written by our team in Nairobi, Kenya.</p>
    </div>
</div>

<div class="bg-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($posts->isEmpty())
        <div class="py-24 text-center">
            <div class="w-20 h-20 rounded-full bg-surface border border-border flex items-center justify-center mx-auto mb-5">
                <svg class="w-9 h-9 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-dark-text mb-2">No articles yet</h2>
            <p class="text-muted text-sm mb-6">We're working on some great content — check back soon.</p>
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 bg-brand text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-brand-dark transition-colors">
                Back to Home
            </a>
        </div>
        @else

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <a href="{{ route('blog.show', $post) }}"
               class="group bg-surface rounded-xl overflow-hidden hover:shadow-md transition-shadow flex flex-col border border-border">

                {{-- Thumbnail --}}
                @if($post->image_path)
                <div class="aspect-video overflow-hidden">
                    <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                </div>
                @else
                <div class="aspect-video bg-brand/5 flex items-center justify-center">
                    <span class="text-brand font-bold text-2xl">WE</span>
                </div>
                @endif

                {{-- Card text --}}
                <div class="p-4 flex flex-col flex-1">
                    <p class="text-xs text-muted mb-1.5">
                        {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
                        &bull; {{ $post->reading_time }} min read
                    </p>
                    <h2 class="font-semibold text-dark-text text-sm leading-snug group-hover:text-brand transition-colors flex-1">
                        {{ $post->title }}
                    </h2>
                    @if($post->excerpt)
                    <p class="text-xs text-muted mt-2 line-clamp-2">{{ $post->excerpt }}</p>
                    @endif
                    <span class="mt-3 text-xs font-semibold text-accent">Read more →</span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
        <div class="mt-10">{{ $posts->links() }}</div>
        @endif

        @endif

        {{-- Bottom CTA --}}
        <div class="mt-14 bg-surface border border-border rounded-2xl p-8 text-center">
            <h2 class="text-xl font-bold text-dark-text mb-2">Looking for the right solution?</h2>
            <p class="text-sm text-muted mb-6 max-w-md mx-auto leading-relaxed">Browse our full range — solar water heaters, elevated towers, heatpumps, and booster pumps. Order online with PesaPal.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-brand text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-brand-dark transition-colors">
                    Shop Products
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 border border-border text-dark-text text-sm font-medium px-6 py-2.5 rounded-xl hover:border-brand hover:text-brand transition-colors">
                    Talk to an Expert
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
