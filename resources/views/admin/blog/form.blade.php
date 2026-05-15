@extends('layouts.admin')
@section('title', $post->exists ? 'Edit Post' : 'New Post')
@section('page-title', $post->exists ? 'Edit Post' : 'New Post')

@section('content')
<form method="POST"
      action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
      enctype="multipart/form-data"
      class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @csrf
    @if($post->exists) @method('PUT') @endif

    {{-- Main content --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl border border-border p-5 space-y-4">

            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}"
                       class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                       required
                       x-data
                       @input="$refs.slug.value = $el.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Slug *</label>
                <input type="text" name="slug" x-ref="slug" value="{{ old('slug', $post->slug) }}"
                       class="w-full border border-border rounded-lg px-3 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand"
                       required>
                @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Excerpt <span class="text-muted font-normal">(shown on listing and homepage)</span></label>
                <textarea name="excerpt" rows="2"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Content *</label>
                <textarea name="content" rows="18"
                          class="w-full border border-border rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-y font-mono"
                          required>{{ old('content', $post->content) }}</textarea>
                <p class="text-xs text-muted mt-1">Plain text. Press Enter for new paragraphs.</p>
                @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-xl border border-border p-5 space-y-4">
            <h3 class="font-semibold text-dark-text text-sm">SEO</h3>
            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            </div>
            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Meta Description</label>
                <textarea name="meta_description" rows="2"
                          class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none">{{ old('meta_description', $post->meta_description) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl border border-border p-5 space-y-4">

            <div class="flex items-center justify-between">
                <label class="text-sm font-medium text-dark-text">Published</label>
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1"
                       {{ old('is_published', $post->is_published) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-border text-brand focus:ring-brand">
            </div>

            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Publish Date <span class="text-muted font-normal">(optional)</span></label>
                <input type="datetime-local" name="published_at"
                       value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                       class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            </div>

            <div>
                <label class="block text-xs font-medium text-dark-text mb-1">Cover Image</label>
                @if($post->image_path)
                <div class="mb-2 rounded-lg overflow-hidden border border-border">
                    <img src="{{ Storage::url($post->image_path) }}" alt="{{ $post->title }}" class="w-full h-32 object-cover">
                </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand file:text-white hover:file:bg-brand-dark">
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 bg-brand hover:bg-brand-dark text-white font-semibold py-2 rounded-lg text-sm transition-colors">
                    {{ $post->exists ? 'Save Changes' : 'Create Post' }}
                </button>
                <a href="{{ route('admin.blog.index') }}"
                   class="flex-1 text-center border border-border text-dark-text py-2 rounded-lg text-sm hover:bg-surface transition-colors">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</form>
@endsection
