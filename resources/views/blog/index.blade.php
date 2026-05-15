@extends('layouts.app')
@section('title', 'Blog & Resources | Waterlift Energy')
@section('meta_description', 'Tips, guides, and insights on water and energy solutions from the Waterlift Energy team.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <p class="text-accent text-xs font-bold uppercase tracking-widest mb-2">Resources</p>
        <h1 class="text-3xl font-bold text-dark-text">Blog & Articles</h1>
        <p class="text-muted mt-2 text-sm">Tips, guides, and insights on water and energy solutions.</p>
    </div>

    @if($posts->isEmpty())
    <div class="py-24 text-center text-muted">
        <svg class="w-12 h-12 mx-auto mb-4 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 12h6m-3-8v.01"/>
        </svg>
        <p class="text-sm">No articles published yet. Check back soon.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($posts as $post)
        <a href="{{ route('blog.show', $post) }}"
           class="group bg-white rounded-xl border border-border overflow-hidden hover:shadow-md transition-shadow flex flex-col">
            @if($post->image_path)
            <div class="aspect-video overflow-hidden bg-surface">
                <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
            </div>
            @else
            <div class="aspect-video bg-brand/5 flex items-center justify-center">
                <span class="text-brand font-bold text-3xl">WE</span>
            </div>
            @endif
            <div class="p-5 flex flex-col flex-1">
                <p class="text-xs text-muted mb-2">
                    {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
                    &bull; {{ $post->reading_time }} min read
                </p>
                <h2 class="font-bold text-dark-text text-base leading-snug mb-2 group-hover:text-brand transition-colors">
                    {{ $post->title }}
                </h2>
                @if($post->excerpt)
                <p class="text-sm text-muted leading-relaxed flex-1 line-clamp-3">{{ $post->excerpt }}</p>
                @endif
                <span class="mt-4 text-xs font-semibold text-accent group-hover:underline">Read more →</span>
            </div>
        </a>
        @endforeach
    </div>

    @if($posts->hasPages())
    <div class="mt-10">{{ $posts->links() }}</div>
    @endif
    @endif

</div>
@endsection
