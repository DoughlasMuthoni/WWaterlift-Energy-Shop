<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity'   => ['sometimes', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active) {
            return response()->json(['error' => 'Product unavailable'], 422);
        }

        $this->cart->addItem($product, max(1, (int) $request->get('quantity', 1)));

        return response()->json([
            'count'   => $this->cart->itemCount(),
            'message' => 'Added to cart',
        ]);
    }
}
