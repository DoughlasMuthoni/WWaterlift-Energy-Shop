@extends('layouts.app')
@section('title', ($post->meta_title ?: $post->title) . ' | Waterlift Energy Blog')
@section('meta_description', $post->meta_description ?: $post->excerpt)
@if($post->image_path)
@section('og_image', url(Storage::url($post->image_path)))
@endif

@section('content')

{{-- Reading progress bar --}}
<div x-data="{ progress: 0 }"
     @scroll.window="progress = Math.min(100, (window.scrollY / Math.max(1, document.documentElement.scrollHeight - window.innerHeight)) * 100)"
     class="fixed top-0 left-0 z-[70] h-[3px] bg-accent pointer-events-none transition-[width] duration-100"
     :style="`width: ${progress}%`">
</div>

{{-- Page header (clean, no image bg) --}}
<div class="bg-brand py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center gap-1.5 text-xs text-white/70 hover:text-white transition-colors mb-5 font-medium">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back to Blog
        </a>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight max-w-3xl mb-4">{{ $post->title }}</h1>
        <div class="flex flex-wrap items-center gap-3 text-white/70 text-xs">
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ ($post->published_at ?? $post->created_at)->format('d M Y') }}
            </span>
            <span class="text-white/30">·</span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $post->reading_time }} min read
            </span>
            <span class="text-white/30">·</span>
            <span class="flex items-center gap-1.5">
                <div class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center">
                    <span class="text-white font-black text-[8px]">WE</span>
                </div>
                Waterlift Energy
            </span>
        </div>
    </div>
</div>


{{-- Share section — bold, eye-catching --}}
<div class="bg-surface border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div x-data="{ copied: false }" class="bg-brand rounded-2xl p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="flex-shrink-0">
                    <p class="text-white font-bold text-sm mb-0.5">Share this article</p>
                    <p class="text-white/60 text-xs">Help others discover this guide</p>
                </div>
                <div class="flex flex-wrap gap-2 sm:ml-auto">

                    {{-- WhatsApp --}}
                    <a href="https://wa.me/?text={{ urlencode($post->title . ' — ' . url()->current() . '?utm_source=share&utm_medium=whatsapp') }}"
                       target="_blank" rel="noopener"
                       class="flex items-center gap-2 bg-[#25D366] hover:bg-[#1da851] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        WhatsApp
                    </a>

                    {{-- X / Twitter --}}
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current() . '?utm_source=share&utm_medium=twitter') }}"
                       target="_blank" rel="noopener"
                       class="flex items-center gap-2 bg-black hover:bg-gray-800 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.747l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                        Post on X
                    </a>

                    {{-- LinkedIn --}}
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current() . '?utm_source=share&utm_medium=linkedin') }}"
                       target="_blank" rel="noopener"
                       class="flex items-center gap-2 bg-[#0A66C2] hover:bg-[#004182] text-white text-sm font-bold px-4 py-2.5 rounded-xl transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                        LinkedIn
                    </a>

                    {{-- Copy link --}}
                    <button @click="navigator.clipboard.writeText('{{ url()->current() }}?utm_source=share&utm_medium=copy'); copied = true; setTimeout(() => copied = false, 2500)"
                            class="flex items-center gap-2 text-sm font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm"
                            :class="copied
                                ? 'bg-success text-white'
                                : 'bg-white text-brand hover:bg-gray-50'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span x-text="copied ? '✓ Copied!' : 'Copy Link'"></span>
                    </button>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Main content + sidebar --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        {{-- Article --}}
        <article class="lg:col-span-2">

            {{-- Excerpt --}}
            @if($post->excerpt)
            <p class="text-base sm:text-lg text-muted leading-relaxed mb-8 pl-5 border-l-4 border-accent italic">{{ $post->excerpt }}</p>
            @endif

            {{-- Body --}}
            <div class="text-[16px] sm:text-[17px] leading-[1.85] text-dark-text space-y-5">
                {!! nl2br(e($post->content)) !!}
            </div>

            {{-- Tags --}}
            <div class="mt-10 pt-6 border-t border-border flex flex-wrap items-center gap-2">
                <span class="text-xs text-muted mr-1">Topics:</span>
                <span class="bg-brand/10 text-brand text-xs font-medium px-3 py-1.5 rounded-full">Water & Energy</span>
                <span class="bg-accent/10 text-accent text-xs font-medium px-3 py-1.5 rounded-full">Kenya</span>
                <span class="bg-surface text-muted text-xs font-medium px-3 py-1.5 rounded-full border border-border">Waterlift Energy</span>
            </div>

            {{-- Newsletter CTA --}}
            <div class="mt-8 rounded-2xl bg-brand px-8 py-10 sm:px-12 sm:py-12 text-center">
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-white text-xl mb-3">Enjoyed this article?</h3>
                <p class="text-white/70 text-sm leading-relaxed mb-7 max-w-sm mx-auto">Get expert guides on water & energy solutions delivered to your inbox — no spam, unsubscribe anytime.</p>
                <a href="{{ route('home') }}#newsletter"
                   class="inline-flex items-center gap-2 bg-accent hover:bg-accent-dark text-white font-bold px-7 py-3 rounded-xl transition-colors text-sm">
                    Subscribe Free →
                </a>
            </div>

            {{-- Prev / Next --}}
            @if($prev || $next)
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                @if($prev)
                <a href="{{ route('blog.show', $prev) }}"
                   class="group bg-surface rounded-xl overflow-hidden border border-border hover:shadow-md hover:border-brand/20 transition-all flex flex-col">
                    @if($prev->image_path)
                    <div class="aspect-video overflow-hidden">
                        <img src="{{ Storage::url($prev->image_path) }}" alt="{{ $prev->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    </div>
                    @else
                    <div class="aspect-video bg-brand/5 flex items-center justify-center">
                        <span class="text-brand font-bold text-xl">WE</span>
                    </div>
                    @endif
                    <div class="p-4">
                        <span class="inline-flex items-center gap-1 text-xs text-muted mb-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Previous
                        </span>
                        <p class="text-sm font-semibold text-dark-text group-hover:text-brand transition-colors line-clamp-2">{{ $prev->title }}</p>
                    </div>
                </a>
                @else<div></div>@endif

                @if($next)
                <a href="{{ route('blog.show', $next) }}"
                   class="group bg-surface rounded-xl overflow-hidden border border-border hover:shadow-md hover:border-brand/20 transition-all flex flex-col">
                    @if($next->image_path)
                    <div class="aspect-video overflow-hidden">
                        <img src="{{ Storage::url($next->image_path) }}" alt="{{ $next->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                    </div>
                    @else
                    <div class="aspect-video bg-brand/5 flex items-center justify-center">
                        <span class="text-brand font-bold text-xl">WE</span>
                    </div>
                    @endif
                    <div class="p-4 text-right">
                        <span class="inline-flex items-center justify-end gap-1 text-xs text-muted mb-1">
                            Next
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                        <p class="text-sm font-semibold text-dark-text group-hover:text-brand transition-colors line-clamp-2">{{ $next->title }}</p>
                    </div>
                </a>
                @else<div></div>@endif
            </div>
            @endif

        </article>

        {{-- Sidebar --}}
        <aside class="lg:col-span-1">
            <div class="lg:sticky lg:top-6 space-y-6">

                {{-- Recent posts — card style matching homepage --}}
                @if($recent->isNotEmpty())
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-dark-text text-sm uppercase tracking-wide">Recent Articles</h3>
                        <a href="{{ route('blog.index') }}" class="text-xs font-semibold text-accent hover:underline">View all →</a>
                    </div>
                    <div class="space-y-4">
                        @foreach($recent as $r)
                        <a href="{{ route('blog.show', $r) }}"
                           class="group bg-surface rounded-xl overflow-hidden border border-border hover:shadow-md transition-shadow flex flex-col">
                            @if($r->image_path)
                            <div class="aspect-video overflow-hidden">
                                <img src="{{ Storage::url($r->image_path) }}" alt="{{ $r->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                            </div>
                            @else
                            <div class="aspect-video bg-brand/5 flex items-center justify-center">
                                <span class="text-brand font-bold text-xl">WE</span>
                            </div>
                            @endif
                            <div class="p-3">
                                <p class="text-xs text-muted mb-1">{{ ($r->published_at ?? $r->created_at)->format('d M Y') }} · {{ $r->reading_time }} min read</p>
                                <p class="text-sm font-semibold text-dark-text group-hover:text-brand transition-colors leading-snug line-clamp-2">{{ $r->title }}</p>
                                <span class="mt-2 text-xs font-semibold text-accent block">Read more →</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Expert advice --}}
                <div class="bg-brand rounded-2xl p-5 text-white">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-base mb-1">Need Expert Advice?</h3>
                    <p class="text-white/70 text-xs leading-relaxed mb-4">Our team is ready to help you choose the right water or energy solution for your home or business in Kenya.</p>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-1.5 bg-white text-brand text-xs font-bold px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        Talk to Us →
                    </a>
                </div>

                {{-- Shop CTA --}}
                <div class="bg-accent/5 border border-accent/20 rounded-xl p-5">
                    <h3 class="font-bold text-dark-text text-sm mb-1">Ready to Buy?</h3>
                    <p class="text-xs text-muted leading-relaxed mb-3">Browse solar water heaters, booster pumps, heatpumps, and elevated towers — order online with PesaPal.</p>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-1.5 bg-accent text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-accent-dark transition-colors">
                        Shop Products →
                    </a>
                </div>

                {{-- WhatsApp --}}
                <a href="https://wa.me/254700000000?text={{ urlencode('Hi, I read your article "' . $post->title . '" and have a question.') }}"
                   target="_blank" rel="noopener"
                   class="flex items-center gap-3 bg-[#25D366] hover:bg-[#1da851] text-white rounded-xl p-4 transition-colors">
                    <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-bold leading-tight">Chat on WhatsApp</p>
                        <p class="text-white/80 text-xs">Ask us anything, anytime</p>
                    </div>
                </a>

            </div>
        </aside>

    </div>
</div>

@endsection
