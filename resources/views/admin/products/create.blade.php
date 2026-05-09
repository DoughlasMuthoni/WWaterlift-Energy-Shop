@extends('layouts.admin')
@section('title', 'New Product')
@section('page-title', 'New Product')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        @include('admin.products.partials.form', ['product' => null])

        <div class="flex gap-3">
            <button type="submit" class="bg-accent hover:bg-accent-dark text-white font-semibold px-6 py-2.5 rounded-lg text-sm">
                Create Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 text-sm text-muted border border-border rounded-lg hover:bg-surface">Cancel</a>
        </div>
    </form>
</div>
@endsection
