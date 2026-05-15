<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpecification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('sku', 'like', "%$search%"));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $products = $query->orderBy('sort_order')->orderBy('name')->paginate(20)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category_id'      => ['required', 'exists:categories,id'],
            'sku'              => ['required', 'string', 'max:100', 'unique:products,sku'],
            'brand'            => ['nullable', 'string', 'max:150'],
            'price'            => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock_status'     => ['required', 'in:in_stock,out_of_stock,made_to_order'],
            'stock_quantity'   => ['nullable', 'integer', 'min:0'],
            'short_description'=> ['nullable', 'string'],
            'description'      => ['nullable', 'string'],
            'is_featured'      => ['boolean'],
            'is_active'        => ['boolean'],
            'sort_order'       => ['nullable', 'integer'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'primary_image'    => ['nullable', 'image', 'max:4096'],
            'images.*'         => ['nullable', 'image', 'max:4096'],
            'spec_keys.*'      => ['nullable', 'string', 'max:150'],
            'spec_values.*'    => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active', true);
        unset($data['primary_image'], $data['images'], $data['spec_keys'], $data['spec_values']);

        if ($request->hasFile('primary_image')) {
            $data['primary_image_path'] = $request->file('primary_image')->store('products', 'public');
        }

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('products', 'public');
                $product->images()->create(['image_path' => $path, 'sort_order' => $i]);
            }
        }

        $this->syncSpecs($product, $request->input('spec_keys', []), $request->input('spec_values', []));

        return redirect()->route('admin.products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'specifications', 'category']);
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category_id'      => ['required', 'exists:categories,id'],
            'sku'              => ['required', 'string', 'max:100', "unique:products,sku,{$product->id}"],
            'brand'            => ['nullable', 'string', 'max:150'],
            'price'            => ['required', 'numeric', 'min:0'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0'],
            'stock_status'     => ['required', 'in:in_stock,out_of_stock,made_to_order'],
            'stock_quantity'   => ['nullable', 'integer', 'min:0'],
            'short_description'=> ['nullable', 'string'],
            'description'      => ['nullable', 'string'],
            'is_featured'      => ['boolean'],
            'is_active'        => ['boolean'],
            'sort_order'       => ['nullable', 'integer'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'primary_image'    => ['nullable', 'image', 'max:4096'],
            'images.*'         => ['nullable', 'image', 'max:4096'],
            'spec_keys.*'      => ['nullable', 'string', 'max:150'],
            'spec_values.*'    => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active');
        unset($data['primary_image'], $data['images'], $data['spec_keys'], $data['spec_values']);

        if ($request->hasFile('primary_image')) {
            if ($product->primary_image_path) {
                Storage::disk('public')->delete($product->primary_image_path);
            }
            $data['primary_image_path'] = $request->file('primary_image')->store('products', 'public');
        }

        $product->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                $path = $img->store('products', 'public');
                $product->images()->create(['image_path' => $path, 'sort_order' => $product->images()->count() + $i]);
            }
        }

        $this->syncSpecs($product, $request->input('spec_keys', []), $request->input('spec_values', []));

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->primary_image_path) {
            Storage::disk('public')->delete($product->primary_image_path);
        }
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_if($image->product_id !== $product->id, 404);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        return back()->with('success', 'Image deleted.');
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'action'   => ['required', 'in:activate,deactivate,delete'],
            'ids'      => ['required', 'array'],
            'ids.*'    => ['integer', 'exists:products,id'],
        ]);

        $products = Product::whereIn('id', $request->ids);

        match ($request->action) {
            'activate'   => $products->update(['is_active' => true]),
            'deactivate' => $products->update(['is_active' => false]),
            'delete'     => $products->get()->each(fn ($p) => $p->delete()),
        };

        return back()->with('success', 'Bulk action applied.');
    }

    private function syncSpecs(Product $product, array $keys, array $values): void
    {
        $product->specifications()->delete();
        foreach ($keys as $i => $key) {
            $key = trim($key);
            $val = trim($values[$i] ?? '');
            if ($key !== '') {
                $product->specifications()->create([
                    'spec_key'   => $key,
                    'spec_value' => $val,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
