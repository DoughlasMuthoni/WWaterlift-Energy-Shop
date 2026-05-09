<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\GmcFeedGenerator;
use Illuminate\Support\Facades\Cache;

class AdminFeedController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('is_active', true)->orderBy('name')->get();
        $lastGenerated = Cache::get('gmc_feed_generated_at');

        return view('admin.feed.index', compact('products', 'lastGenerated'));
    }

    public function generate(GmcFeedGenerator $generator)
    {
        $generator->generate();
        Cache::put('gmc_feed_generated_at', now(), now()->addDays(2));

        return back()->with('success', 'Feed regenerated successfully.');
    }
}
