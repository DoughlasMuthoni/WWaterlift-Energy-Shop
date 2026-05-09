@extends('layouts.admin')
@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

{{-- Toolbar --}}
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex gap-2 flex-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..."
            class="flex-1 border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        <select name="category" class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" class="border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="bg-brand text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-brand-dark">Filter</button>
        @if(request()->hasAny(['search','category','status']))
        <a href="{{ route('admin.products.index') }}" class="px-3 py-2 text-sm text-muted hover:text-dark-text border border-border rounded-lg">Clear</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="bg-accent hover:bg-accent-dark text-white font-semibold px-5 py-2 rounded-lg text-sm whitespace-nowrap">
        + New Product
    </a>
</div>

<form method="POST" action="{{ route('admin.products.bulk') }}" id="bulk-form">
    @csrf
    <div class="bg-white rounded-xl border border-border overflow-hidden">
        {{-- Bulk actions --}}
        <div class="px-5 py-3 border-b border-border flex items-center gap-3 bg-surface">
            <input type="checkbox" id="select-all" class="rounded border-border" onchange="document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked)">
            <label for="select-all" class="text-xs text-muted">Select all</label>
            <select name="action" class="border border-border rounded px-2 py-1 text-xs">
                <option value="">Bulk action</option>
                <option value="activate">Activate</option>
                <option value="deactivate">Deactivate</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit" onclick="return confirm('Apply bulk action?')" class="bg-brand text-white text-xs px-3 py-1 rounded hover:bg-brand-dark">Apply</button>
            <span class="text-xs text-muted ml-auto">{{ $products->total() }} products</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-border">
                    <tr>
                        <th class="w-8 px-5 py-3"></th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Product</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Category</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">SKU</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Price</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Stock</th>
                        <th class="text-left px-5 py-3 font-medium text-muted">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($products as $product)
                    <tr class="hover:bg-surface/50">
                        <td class="px-5 py-3">
                            <input type="checkbox" name="ids[]" value="{{ $product->id }}" class="row-check rounded border-border">
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                @if($product->primary_image_path)
                                <img src="{{ Storage::url($product->primary_image_path) }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                                @else
                                <div class="w-10 h-10 rounded-lg bg-brand/10 flex items-center justify-center flex-shrink-0">
                                    <span class="text-brand text-xs font-bold">WE</span>
                                </div>
                                @endif
                                <div>
                                    <p class="font-medium">{{ $product->name }}</p>
                                    @if($product->is_featured)
                                    <span class="text-xs text-accent">Featured</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-muted">{{ $product->category->name }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-muted">{{ $product->sku }}</td>
                        <td class="px-5 py-3 font-semibold">KES {{ number_format($product->price) }}</td>
                        <td class="px-5 py-3">
                            @if($product->stock_status === 'in_stock')
                            <span class="text-xs text-success font-medium">In Stock</span>
                            @elseif($product->stock_status === 'made_to_order')
                            <span class="text-xs text-brand font-medium">Made to Order</span>
                            @else
                            <span class="text-xs text-red-600 font-medium">Out of Stock</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-accent text-xs hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 text-xs hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center text-muted">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</form>

<div class="mt-4">{{ $products->links() }}</div>

@endsection
