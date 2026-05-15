@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.blog.create') }}"
       class="inline-flex items-center gap-2 bg-brand hover:bg-brand-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Post
    </a>
</div>

<div class="bg-white rounded-xl border border-border overflow-hidden">
    @if($posts->isEmpty())
    <div class="py-16 text-center text-muted">
        <p class="text-sm">No blog posts yet. <a href="{{ route('admin.blog.create') }}" class="text-brand hover:underline">Create the first one →</a></p>
    </div>
    @else
    <table class="w-full text-sm">
        <thead class="bg-surface border-b border-border">
            <tr>
                <th class="text-left px-5 py-3 font-medium text-muted">Title</th>
                <th class="text-left px-5 py-3 font-medium text-muted hidden sm:table-cell">Status</th>
                <th class="text-left px-5 py-3 font-medium text-muted hidden md:table-cell">Published</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-border">
            @foreach($posts as $post)
            <tr>
                <td class="px-5 py-3">
                    <p class="font-medium text-dark-text line-clamp-1">{{ $post->title }}</p>
                    <p class="text-xs text-muted font-mono">{{ $post->slug }}</p>
                </td>
                <td class="px-5 py-3 hidden sm:table-cell">
                    @if($post->is_published)
                    <span class="text-[10px] font-bold text-white bg-success px-2 py-0.5 rounded-full">Published</span>
                    @else
                    <span class="text-[10px] font-bold text-white bg-muted px-2 py-0.5 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-muted hidden md:table-cell">
                    {{ $post->published_at ? $post->published_at->format('d M Y') : '—' }}
                </td>
                <td class="px-5 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.blog.edit', $post) }}" class="text-xs text-brand hover:underline mr-3">Edit</a>
                    <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline"
                          onsubmit="return confirm('Delete this post?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-500 hover:text-red-700">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($posts->hasPages())
    <div class="px-5 py-4 border-t border-border">
        {{ $posts->links() }}
    </div>
    @endif
    @endif
</div>
@endsection
