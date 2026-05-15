<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = trim($request->input('q', ''));

        $results = collect();

        if (strlen($query) >= 2) {
            $results = Product::with('category')
                ->where('is_active', true)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('short_description', 'like', "%{$query}%")
                      ->orWhere('brand', 'like', "%{$query}%")
                      ->orWhere('sku', 'like', "%{$query}%");
                })
                ->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$query}%"])
                ->orderBy('is_featured', 'desc')
                ->paginate(24)
                ->withQueryString();
        }

        return view('pages.search', [
            'query'   => $query,
            'results' => $results,
        ]);
    }
}
