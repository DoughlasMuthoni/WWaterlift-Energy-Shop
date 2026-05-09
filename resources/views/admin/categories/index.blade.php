@extends('layouts.admin')
@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

    {{-- Category list --}}
    <div class="lg:col-span-3">
        <div class="bg-white rounded-xl border border-border overflow-hidden">
            <div class="px-5 py-4 border-b border-border">
                <h2 class="font-semibold text-dark-text">All Categories</h2>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-surface border-b border-border">
                    <tr>
                        <th class="text-left px-5 py-3 font-medium text-muted">Name</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Products</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Order</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>

                {{--
                    Each category gets its OWN <tbody x-data> so both rows (main + edit)
                    share the same Alpine scope. Sibling <tr> elements cannot share scope;
                    wrapping them in a <tbody> is valid HTML5 and solves this cleanly.
                --}}
                @forelse($categories as $cat)
                <tbody x-data="{ editing: false }" class="divide-y divide-border">

                    {{-- Main row --}}
                    <tr class="hover:bg-surface/50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($cat->image_path)
                                <img src="{{ Storage::url($cat->image_path) }}" alt="" class="w-8 h-8 rounded-lg object-cover">
                                @endif
                                <span class="font-medium">{{ $cat->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-muted">{{ $cat->products_count }}</td>
                        <td class="px-5 py-3 text-muted">{{ $cat->sort_order }}</td>
                        <td class="px-5 py-3">
                            <div class="flex gap-3 items-center">
                                <button @click="editing = !editing"
                                        :class="editing ? 'text-brand font-semibold' : 'text-accent'"
                                        class="text-xs hover:underline">
                                    <span x-text="editing ? 'Cancel' : 'Edit'">Edit</span>
                                </button>
                                @if($cat->products_count === 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                      onsubmit="return confirm('Delete this category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 text-xs hover:underline">Delete</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Inline edit row — shares x-data scope from parent <tbody> --}}
                    <tr x-show="editing" style="display:none;" class="bg-surface/50 border-t border-accent/20">
                        <td colspan="4" class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.categories.update', $cat) }}"
                                  enctype="multipart/form-data"
                                  class="flex gap-3 items-end flex-wrap">
                                @csrf @method('PUT')
                                <div>
                                    <label class="text-xs text-muted block mb-1">Name</label>
                                    <input type="text" name="name" value="{{ $cat->name }}" required
                                           class="border border-border rounded px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                                </div>
                                <div>
                                    <label class="text-xs text-muted block mb-1">Sort Order</label>
                                    <input type="number" name="sort_order" value="{{ $cat->sort_order }}"
                                           class="border border-border rounded px-2 py-1.5 text-sm w-20 focus:outline-none focus:ring-2 focus:ring-brand">
                                </div>
                                <div>
                                    <label class="text-xs text-muted block mb-1">Image</label>
                                    <input type="file" name="image" accept="image/*" class="text-xs text-muted">
                                </div>
                                <button type="submit"
                                        class="bg-brand text-white text-sm px-4 py-1.5 rounded-lg hover:bg-brand-dark">
                                    Save
                                </button>
                            </form>
                        </td>
                    </tr>

                </tbody>
                @empty
                <tbody>
                    <tr><td colspan="4" class="px-5 py-8 text-center text-muted">No categories yet.</td></tr>
                </tbody>
                @endforelse

            </table>
        </div>
    </div>

    {{-- Add new category --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-border p-6">
            <h2 class="font-semibold text-dark-text mb-4">Add Category</h2>
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Name *</label>
                    <input type="text" name="name" required
                           class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Description</label>
                    <textarea name="description" rows="2"
                              class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="0"
                           class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                </div>
                <div>
                    <label class="block text-sm font-medium text-dark-text mb-1">Image</label>
                    <input type="file" name="image" accept="image/*" class="text-sm text-muted">
                </div>
                <button type="submit"
                        class="w-full bg-accent hover:bg-accent-dark text-white font-semibold py-2 rounded-lg text-sm">
                    Create Category
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
