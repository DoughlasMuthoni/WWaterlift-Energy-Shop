@extends('layouts.admin')
@section('title', 'Banners')
@section('page-title', 'Carousel Banners')

@section('content')

@if(session('success'))
<div class="mb-5 bg-success/10 border border-success/30 text-success rounded-lg px-4 py-3 text-sm">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Upload --}}
    <div class="bg-white rounded-xl border border-border p-6">
        <h2 class="font-semibold text-dark-text mb-1">Add Banner</h2>
        <p class="text-sm text-muted mb-5">Recommended: 1200×148px landscape image. JPG, PNG, or WebP.</p>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4"
              x-data="{ previewUrl: null }">
            @csrf

            <div x-show="previewUrl" style="display:none" class="mb-2">
                <img :src="previewUrl" class="w-full rounded-lg object-cover" style="height:80px">
            </div>

            <div>
                <label class="block text-sm font-medium text-dark-text mb-1">Select Image</label>
                <input type="file" name="image" accept="image/*" required
                       @change="previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                       class="block w-full text-sm text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-surface file:text-dark-text hover:file:bg-border cursor-pointer">
                @error('image')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-brand hover:bg-brand-dark text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                Upload Banner
            </button>
        </form>

        <div class="mt-6 p-4 bg-surface rounded-lg border border-border text-xs text-muted space-y-1">
            <p class="font-semibold text-dark-text mb-1">Tips</p>
            <p>• Banners display at 148px tall on the Products page.</p>
            <p>• Keep text in the image clear and readable on mobile.</p>
            <p>• Use promotional images (seasonal offers, new arrivals).</p>
            <p>• Drag order is display order — delete and re-upload to reorder.</p>
        </div>
    </div>

    {{-- Current banners --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-border overflow-hidden">
            <div class="px-5 py-4 border-b border-border flex items-center justify-between">
                <h2 class="font-semibold text-dark-text">Current Banners ({{ count($banners) }})</h2>
                @if(count($banners) === 0)
                <span class="text-xs text-muted">No banners — fallback images are displayed</span>
                @endif
            </div>

            @if(count($banners) === 0)
            <div class="px-5 py-12 text-center text-muted text-sm">
                <svg class="w-10 h-10 mx-auto mb-3 text-border" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p>No banners uploaded yet.</p>
                <p class="text-xs mt-1">Upload your first banner using the form on the left.</p>
            </div>
            @else
            <div class="divide-y divide-border">
                @foreach($banners as $idx => $path)
                <div class="flex items-center gap-4 px-5 py-4">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-surface border border-border flex items-center justify-center text-xs font-bold text-muted">
                        {{ $idx + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <img src="{{ Storage::url($path) }}" alt="Banner {{ $idx + 1 }}"
                             class="w-full rounded-lg object-cover" style="height:72px">
                        <p class="text-xs text-muted mt-1 truncate font-mono">{{ basename($path) }}</p>
                    </div>
                    <form action="{{ route('admin.banners.destroy', $idx) }}" method="POST"
                          onsubmit="return confirm('Delete this banner?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="flex-shrink-0 text-red-500 hover:text-red-700 text-sm border border-red-200 hover:border-red-400 rounded-lg px-3 py-1.5 transition-colors">
                            Delete
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

</div>

@endsection
