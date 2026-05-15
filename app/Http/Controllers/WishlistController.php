<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;

class WishlistController extends Controller
{
    public function toggle(Product $product): JsonResponse
    {
        $userId = auth()->id();

        $existing = WishlistItem::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['wishlisted' => false]);
        }

        WishlistItem::create(['user_id' => $userId, 'product_id' => $product->id]);

        return response()->json(['wishlisted' => true]);
    }
}
