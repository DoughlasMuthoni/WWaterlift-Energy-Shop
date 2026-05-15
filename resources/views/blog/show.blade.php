@extends('layouts.app')
@section('title', ($post->meta_title ?: $post->title) . ' | Waterlift Energy Blog')
@section('meta_description', $post->meta_description ?: $post->excerpt)
@if($post->image_path)
@section('og_image', url(Storage::url($post->image_path)))
@endif

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        {{-- Article --}}
        <article class="lg:col-span-2">

            <x-breadcrumb :crumbs="[
                'Home'  => route('home'),
                'Blog'  => route('blog.index'),
                $post->title => '#',
            ]" />

            <div class="mt-6">
                <p class="text-xs text-muted mb-3">
                    {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
                    &bull; {{ $post->reading_time }} min read
                </p>
                <h1 class="text-2xl md:text-3xl font-bold text-dark-text leading-tight mb-4">{{ $post->title }}</h1>

                @if($post->excerpt)
                <p class="text-muted text-base leading-relaxed mb-6 border-l-4 border-accent pl-4">{{ $post->excerpt }}</p>
                @endif

                @if($post->image_path)
                <div class="rounded-2xl overflow-hidden mb-8 aspect-video">
                    <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover">
                </div>
                @endif

                <div class="prose prose-sm max-w-none text-dark-text leading-relaxed space-y-4">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>
        </article>

        {{-- Sidebar --}}
        <aside class="lg:col-span-1">
            <div class="lg:sticky lg:top-6 space-y-6">

                @if($recent->isNotEmpty())
                <div class="bg-white border border-border rounded-xl p-5">
                    <h2 class="font-bold text-dark-text mb-4 text-sm uppercase tracking-wide">More Articles</h2>
                    <div class="space-y-4">
                        @foreach($recent as $r)
                        <a href="{{ route('blog.show', $r) }}" class="flex gap-3 group">
                            @if($r->image_path)
                            <img src="{{ Storage::url($r->image_path) }}" alt="{{ $r->title }}"
                                 class="w-16 h-16 object-cover rounded-lg flex-shrink-0 bg-surface" loading="lazy">
                            @else
                            <div class="w-16 h-16 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-brand font-bold text-xs">WE</span>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-dark-text group-hover:text-brand transition-colors leading-snug line-clamp-2">{{ $r->title }}</p>
                                <p class="text-xs text-muted mt-0.5">{{ ($r->published_at ?? $r->created_at)->format('d M Y') }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="bg-brand/5 border border-brand/20 rounded-xl p-5">
                    <h2 class="font-bold text-brand mb-2 text-sm">Need Expert Advice?</h2>
                    <p class="text-xs text-muted leading-relaxed mb-4">Our team is ready to help you choose the right water or energy solution for your needs.</p>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-1.5 bg-brand text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-brand-dark transition-colors">
                        Contact Us →
                    </a>
                </div>

            </div>
        </aside>
    </div>
</div>
@endsection
