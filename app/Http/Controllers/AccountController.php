<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\WishlistItem;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function orders()
    {
        $orders = auth()->user()
            ->orders()
            ->latest()
            ->paginate(15);

        return view('account.orders', compact('orders'));
    }

    public function orderDetail(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('account.order-detail', compact('order'));
    }

    public function invoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items');

        return view('pdf.invoice', compact('order'));
    }

    public function wishlist()
    {
        $items = WishlistItem::where('user_id', auth()->id())
            ->with(['product.category', 'product.images'])
            ->latest()
            ->get();

        return view('account.wishlist', compact('items'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'county'  => ['nullable', 'string', 'max:100'],
        ]);

        $user = auth()->user();

        $user->update([
            'name'  => $validated['name'],
            'phone' => $validated['phone'],
            'shipping_address' => array_merge(
                $user->shipping_address ?? [],
                [
                    'address' => $validated['address'] ?? '',
                    'county'  => $validated['county'] ?? '',
                ]
            ),
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
