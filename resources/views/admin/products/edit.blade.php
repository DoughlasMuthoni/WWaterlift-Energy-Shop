@extends('layouts.admin')
@section('title', 'Edit: '.$product->name)
@section('page-title', 'Edit Product')

@section('content')
<div class="max-w-3xl">

    {{-- Update form --}}
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @include('admin.products.partials.form', ['product' => $product])

        <div class="flex gap-3 items-center">
            <button type="submit" class="bg-accent hover:bg-accent-dark text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
                Save Changes
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 text-sm text-muted border border-border rounded-lg hover:bg-surface">Cancel</a>
        </div>
    </form>

    {{-- Delete form is OUTSIDE the update form so it cannot interfere --}}
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
          onsubmit="return confirm('Delete this product permanently? This cannot be undone.')"
          class="mt-4 flex justify-end">
        @csrf @method('DELETE')
        <button type="submit" class="px-4 py-2.5 text-sm text-red-600 border border-red-200 rounded-lg hover:bg-red-50">
            Delete Product
        </button>
    </form>
</div>
@endsection
