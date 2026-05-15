<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class AdminReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = ProductReview::with('product')
            ->when($request->filter === 'pending', fn ($q) => $q->where('is_approved', false))
            ->when($request->filter === 'approved', fn ($q) => $q->where('is_approved', true))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $pendingCount = ProductReview::where('is_approved', false)->count();

        return view('admin.reviews.index', compact('reviews', 'pendingCount'));
    }

    public function approve(ProductReview $review)
    {
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Review approved.');
    }

    public function destroy(ProductReview $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }
}
