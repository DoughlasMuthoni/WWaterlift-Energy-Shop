<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Ga4MeasurementProtocol;
use App\Services\PesaPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function __construct(
        private PesaPalService $pesaPal,
        private Ga4MeasurementProtocol $ga4
    ) {}

    public function confirmation(Order $order)
    {
        if (auth()->check() && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.confirmation', compact('order'));
    }

    public function handleCallback(Request $request)
    {
        $trackingId = $request->input('OrderTrackingId');
        $reference = $request->input('OrderMerchantReference');

        if (!$trackingId || !$reference) {
            Log::warning('PesaPal callback missing params', $request->all());
            return response()->json(['status' => 'ignored'], 200);
        }

        $order = Order::where('reference', $reference)->first();

        if (!$order || $order->status === 'paid') {
            return response()->json(['status' => 'ok'], 200);
        }

        try {
            $status = $this->pesaPal->getTransactionStatus($trackingId);

            if ($this->pesaPal->isPaymentSuccessful($status)) {
                $order->update([
                    'status' => 'paid',
                    'pesapal_order_tracking_id' => $trackingId,
                    'pesapal_merchant_reference' => $status['merchant_reference'] ?? $reference,
                ]);

                $this->ga4->sendPurchaseEvent($order);

                Mail::to($order->customer_email)
                    ->queue(new \App\Mail\OrderConfirmation($order));
            }
        } catch (\Throwable $e) {
            Log::error('PesaPal callback processing error', [
                'order' => $reference,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    public function track(Request $request)
    {
        $order = null;

        if ($request->isMethod('post')) {
            $request->validate([
                'reference' => ['required', 'string'],
                'email' => ['required', 'email'],
            ]);

            $order = Order::with('items')
                ->where('reference', $request->reference)
                ->where('customer_email', $request->email)
                ->first();
        }

        return view('checkout.track', compact('order'));
    }
}
