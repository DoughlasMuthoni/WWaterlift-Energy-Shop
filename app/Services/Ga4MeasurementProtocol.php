<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Ga4MeasurementProtocol
{
    private string $measurementId;
    private string $apiSecret;
    private string $endpoint = 'https://www.google-analytics.com/mp/collect';

    public function __construct()
    {
        $this->measurementId = config('ga4.measurement_id', '');
        $this->apiSecret = config('ga4.api_secret', '');
    }

    public function sendPurchaseEvent(Order $order): bool
    {
        if (!$this->measurementId || !$this->apiSecret) {
            return false;
        }

        if ($order->ga4_purchase_sent) {
            return true;
        }

        $payload = [
            'client_id' => $order->reference,
            'events' => [[
                'name' => 'purchase',
                'params' => [
                    'transaction_id' => $order->reference,
                    'value' => (float) $order->total,
                    'currency' => $order->currency,
                    'shipping' => (float) $order->shipping_cost,
                    'items' => $order->toGa4Items(),
                ],
            ]],
        ];

        $response = Http::post(
            "{$this->endpoint}?measurement_id={$this->measurementId}&api_secret={$this->apiSecret}",
            $payload
        );

        if ($response->successful()) {
            $order->update(['ga4_purchase_sent' => true]);
            return true;
        }

        Log::error('GA4 Measurement Protocol failed', [
            'order' => $order->reference,
            'status' => $response->status(),
        ]);

        return false;
    }
}
