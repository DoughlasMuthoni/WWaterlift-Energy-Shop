{{-- Shared product form fields for create and edit --}}
@php $p = $product; @endphp

<div class="bg-white rounded-xl border border-border p-6 space-y-4">
    <h2 class="font-semibold text-dark-text text-sm uppercase tracking-wide">Basic Info</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-dark-text mb-1">Product Name *</label>
            <input type="text" name="name" value="{{ old('name', $p?->name) }}" required
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Category *</label>
            <select name="category_id" required class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                <option value="">Select category</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $p?->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">SKU *</label>
            <input type="text" name="sku" value="{{ old('sku', $p?->sku) }}" required
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Brand</label>
            <input type="text" name="brand" value="{{ old('brand', $p?->brand) }}"
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Price (KES) *</label>
            <input type="number" name="price" value="{{ old('price', $p?->price) }}" min="0" step="0.01" required
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Compare-at Price (KES)</label>
            <input type="number" name="compare_at_price" value="{{ old('compare_at_price', $p?->compare_at_price) }}" min="0" step="0.01"
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand"
                placeholder="Leave blank if no discount">
            <p class="text-xs text-muted mt-0.5">Shown as strikethrough "was" price when higher than the selling price.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Stock Status *</label>
            <select name="stock_status" required class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
                <option value="in_stock" @selected(old('stock_status', $p?->stock_status) === 'in_stock')>In Stock</option>
                <option value="made_to_order" @selected(old('stock_status', $p?->stock_status) === 'made_to_order')>Made to Order</option>
                <option value="out_of_stock" @selected(old('stock_status', $p?->stock_status) === 'out_of_stock')>Out of Stock</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Stock Quantity</label>
            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $p?->stock_quantity) }}" min="0"
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>

        <div>
            <label class="block text-sm font-medium text-dark-text mb-1">Sort Order</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $p?->sort_order ?? 0) }}"
                class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-dark-text mb-1">Short Description</label>
        <textarea name="short_description" rows="3"
            class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-y">{{ old('short_description', $p?->short_description) }}</textarea>
        <p class="text-xs text-muted mt-0.5">Shown on product cards and listing pages.</p>
    </div>

    <div>
        <label class="block text-sm font-medium text-dark-text mb-1">Full Description</label>
        <textarea name="description" rows="12"
            class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-y">{{ old('description', $p?->description) }}</textarea>
        <p class="text-xs text-muted mt-0.5">Full product details and features. No character limit.</p>
    </div>

    <div class="flex gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $p?->is_featured)) class="rounded border-border">
            <span class="text-sm text-dark-text">Featured product</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $p ? $p->is_active : true)) class="rounded border-border">
            <span class="text-sm text-dark-text">Active (visible on site)</span>
        </label>
    </div>
</div>

{{-- Images --}}
<div class="bg-white rounded-xl border border-border p-6 space-y-5">
    <h2 class="font-semibold text-dark-text text-sm uppercase tracking-wide">Images</h2>

    {{-- Primary image --}}
    <div x-data="{ previewUrl: null }">
        <p class="text-xs font-semibold text-muted uppercase tracking-wide mb-2">Primary Image</p>

        {{-- Existing saved image --}}
        @if($p && $p->primary_image_path)
        <div class="flex items-start gap-4 mb-3">
            <img src="{{ Storage::url($p->primary_image_path) }}" alt="Primary"
                 class="w-28 h-28 object-cover rounded-lg border border-border">
            <div class="text-sm text-muted">
                <p class="mb-1">Current primary image</p>
                <p class="text-xs">Upload a new one below to replace it.</p>
            </div>
        </div>
        @endif

        {{-- New upload preview (shows immediately on file select) --}}
        <div x-show="previewUrl" style="display:none;" class="mb-3">
            <p class="text-xs text-muted mb-2">New image preview:</p>
            <img :src="previewUrl" class="w-28 h-28 object-cover rounded-lg border-2 border-accent">
        </div>

        <input type="file" name="primary_image" accept="image/*"
               @change="previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
               class="block text-sm text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-surface file:text-dark-text hover:file:bg-border cursor-pointer">
        <p class="text-xs text-muted mt-1">Recommended: at least 800×800px. JPG or PNG.</p>
    </div>

    {{-- Gallery images --}}
    <div x-data="{ previews: [] }">
        <p class="text-xs font-semibold text-muted uppercase tracking-wide mb-2">Gallery Images</p>

        {{-- Saved gallery images — delete via fetch to avoid nested forms --}}
        @if($p && $p->images->isNotEmpty())
        <div class="flex gap-3 flex-wrap mb-3">
            @foreach($p->images->sortBy('sort_order') as $img)
            <div class="relative group" x-data="{ deleting: false }">
                <img src="{{ Storage::url($img->image_path) }}" alt=""
                     class="w-20 h-20 object-cover rounded-lg border border-border"
                     :class="deleting ? 'opacity-40' : ''">
                <button type="button"
                        :disabled="deleting"
                        @click="if(confirm('Delete this image?')) {
                            deleting = true;
                            fetch('{{ route('admin.products.images.destroy', [$p, $img]) }}', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: '_token={{ csrf_token() }}&_method=DELETE'
                            }).then(r => {
                                if (r.ok) $el.closest('.group').remove();
                                else { alert('Failed to delete image.'); deleting = false; }
                            }).catch(() => { alert('Failed to delete image.'); deleting = false; });
                        }"
                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity bg-black/30 rounded-lg">
                    <span class="bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-lg">✕</span>
                </button>
            </div>
            @endforeach
        </div>
        @endif

        {{-- New gallery previews --}}
        <template x-if="previews.length > 0">
            <div class="mb-3">
                <p class="text-xs text-muted mb-2">New images to upload (<span x-text="previews.length"></span>):</p>
                <div class="flex gap-2 flex-wrap">
                    <template x-for="(url, i) in previews" :key="i">
                        <img :src="url" class="w-20 h-20 object-cover rounded-lg border-2 border-accent">
                    </template>
                </div>
            </div>
        </template>

        <input type="file" name="images[]" accept="image/*" multiple
               @change="previews = Array.from($event.target.files).map(f => URL.createObjectURL(f))"
               class="block text-sm text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-surface file:text-dark-text hover:file:bg-border cursor-pointer">
        <p class="text-xs text-muted mt-1">Select multiple files to upload several at once. Hover a saved image to delete it.</p>
    </div>
</div>

{{-- Specifications --}}
<div class="bg-white rounded-xl border border-border p-6 space-y-4" x-data="{ specs: {{ $p && $p->specifications->isNotEmpty() ? $p->specifications->map(fn($s) => ['key' => $s->spec_key, 'val' => $s->spec_value])->toJson() : '[]' }} }">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-dark-text text-sm uppercase tracking-wide">Specifications</h2>
        <button type="button" @click="specs.push({key:'',val:''})" class="text-accent text-xs hover:underline">+ Add row</button>
    </div>

    <template x-for="(spec, i) in specs" :key="i">
        <div class="flex gap-3 items-center">
            <input type="text" :name="'spec_keys['+i+']'" x-model="spec.key" placeholder="e.g. Capacity"
                class="flex-1 border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            <input type="text" :name="'spec_values['+i+']'" x-model="spec.val" placeholder="e.g. 500L"
                class="flex-1 border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
            <button type="button" @click="specs.splice(i,1)" class="text-red-400 hover:text-red-600 text-xs">✕</button>
        </div>
    </template>

    <template x-if="specs.length === 0">
        <p class="text-sm text-muted">No specifications yet. Click "Add row" to add.</p>
    </template>
</div>

{{-- SEO --}}
<div class="bg-white rounded-xl border border-border p-6 space-y-4">
    <h2 class="font-semibold text-dark-text text-sm uppercase tracking-wide">SEO</h2>
    <div>
        <label class="block text-sm font-medium text-dark-text mb-1">Meta Title</label>
        <input type="text" name="meta_title" value="{{ old('meta_title', $p?->meta_title) }}" maxlength="255"
            class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand">
    </div>
    <div>
        <label class="block text-sm font-medium text-dark-text mb-1">Meta Description</label>
        <textarea name="meta_description" rows="2" maxlength="500"
            class="w-full border border-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand resize-none">{{ old('meta_description', $p?->meta_description) }}</textarea>
    </div>
</div>
