<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('reference', 'like', "%$s%")->orWhere('customer_email', 'like', "%$s%")->orWhere('customer_name', 'like', "%$s%"));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function export(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('reference', 'like', "%$s%")->orWhere('customer_email', 'like', "%$s%")->orWhere('customer_name', 'like', "%$s%"));
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $orders = $query->get();

        $filename = 'orders-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Customer Name', 'Email', 'Phone', 'Status', 'Items', 'Total (KES)', 'Date']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->reference,
                    $order->customer_name,
                    $order->customer_email,
                    $order->customer_phone,
                    $order->status,
                    $order->items->count(),
                    number_format($order->total, 2),
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status'         => ['required', 'in:pending,paid,processing,shipped,delivered,cancelled,refunded'],
            'internal_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update([
            'status'         => $request->status,
            'internal_notes' => $request->internal_notes ?? $order->internal_notes,
        ]);

        if (in_array($request->status, ['shipped', 'delivered', 'cancelled'])) {
            Mail::to($order->customer_email)->queue(new OrderConfirmation($order));
        }

        return back()->with('success', 'Order status updated.');
    }
}
