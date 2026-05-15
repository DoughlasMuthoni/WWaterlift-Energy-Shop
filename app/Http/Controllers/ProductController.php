<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function show(Category $category, Product $product)
    {
        abort_if($product->category_id !== $category->id, 404);
        abort_if(!$product->is_active, 404);

        $product->load(['images', 'specifications', 'category', 'approvedQuestions']);

        $related = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'category', 'related'));
    }
}
