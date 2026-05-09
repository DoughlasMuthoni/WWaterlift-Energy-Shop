<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\Order;
use App\Models\Product;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'orders_today'   => Order::whereDate('created_at', today())->count(),
            'orders_week'    => Order::where('created_at', '>=', now()->startOfWeek())->count(),
            'orders_month'   => Order::where('created_at', '>=', now()->startOfMonth())->count(),
            'revenue_month'  => Order::where('status', 'paid')->where('created_at', '>=', now()->startOfMonth())->sum('total'),
            'low_stock'      => Product::where('is_active', true)->where('stock_status', 'out_of_stock')->count(),
            'unread_contacts'=> ContactSubmission::where('is_read', false)->count(),
        ];

        $recentOrders = Order::with('items')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
