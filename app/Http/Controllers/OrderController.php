<?php

namespace App\Http\Controllers;

use App\Mail\AdminOrderNotification;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\User;
use App\Services\Ga4MeasurementProtocol;
use App\Services\PesaPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(
        private PesaPalService $pesaPal,
        private Ga4MeasurementProtocol $ga4
    ) {}

    public function confirmation(Order $order, Request $request)
    {
        // Verify payment immediately if IPN hasn't fired yet
        if ($order->status === 'pending' && $request->filled('OrderTrackingId')) {
            try {
                $this->processPayment($order, $request->input('OrderTrackingId'));
                $order->refresh();
            } catch (\Throwable $e) {
                Log::error('Confirmation page payment verify failed', ['error' => $e->getMessage()]);
            }
        }

        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.confirmation', compact('order'));
    }

    public function handleCallback(Request $request)
    {
        $trackingId = $request->input('OrderTrackingId');
        $reference  = $request->input('OrderMerchantReference');

        if (!$trackingId || !$reference) {
            Log::warning('PesaPal callback missing params', $request->all());
            return response()->json(['status' => 'ignored'], 200);
        }

        $order = Order::where('reference', $reference)->first();

        if (!$order || $order->status === 'paid') {
            return response()->json(['status' => 'ok'], 200);
        }

        try {
            $this->processPayment($order, $trackingId);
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
                'email'     => ['required', 'email'],
            ]);

            $order = Order::with('items')
                ->where('reference', $request->reference)
                ->where('customer_email', $request->email)
                ->first();
        }

        return view('checkout.track', compact('order'));
    }

    private function processPayment(Order $order, string $trackingId): void
    {
        $status = $this->pesaPal->getTransactionStatus($trackingId);

        if (!$this->pesaPal->isPaymentSuccessful($status)) {
            return;
        }

        $order->refresh();
        if ($order->status === 'paid') {
            return; // Already processed — guard against race between IPN and confirmation page
        }

        $order->update([
            'status'                     => 'paid',
            'pesapal_order_tracking_id'  => $trackingId,
            'pesapal_merchant_reference' => $status['merchant_reference'] ?? $order->reference,
        ]);

        $this->ga4->sendPurchaseEvent($order);

        $isNewAccount       = false;
        $passwordResetToken = null;

        $user = User::firstOrNew(['email' => $order->customer_email]);

        if (!$user->exists) {
            $user->name     = $order->customer_name;
            $user->phone    = $order->customer_phone;
            $user->password = Hash::make(Str::random(32));
            $user->save();
            $isNewAccount = true;
        }

        if (!$order->user_id) {
            $order->update(['user_id' => $user->id]);
        }

        if ($isNewAccount) {
            $passwordResetToken = Password::createToken($user);
        }

        Mail::to($order->customer_email)
            ->send(new OrderConfirmation($order, $isNewAccount, $passwordResetToken));

        Mail::to(env('ADMIN_EMAIL'))
            ->send(new AdminOrderNotification($order));
    }
}
