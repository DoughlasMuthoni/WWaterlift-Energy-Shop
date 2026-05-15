<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PesaPalService
{
    private string $baseUrl;
    private string $consumerKey;
    private string $consumerSecret;

    public function __construct()
    {
        $env = config('pesapal.environment', 'sandbox');
        $this->baseUrl = $env === 'live'
            ? 'https://pay.pesapal.com/v3'
            : 'https://cybqa.pesapal.com/pesapalv3';

        $this->consumerKey = config('pesapal.consumer_key');
        $this->consumerSecret = config('pesapal.consumer_secret');
    }

    public function getAccessToken(): string
    {
        return Cache::remember('pesapal_token', 270, function () {
            $response = Http::post("{$this->baseUrl}/api/Auth/RequestToken", [
                'consumer_key' => $this->consumerKey,
                'consumer_secret' => $this->consumerSecret,
            ]);

            if (!$response->successful()) {
                Log::error('PesaPal auth failed', ['response' => $response->body()]);
                throw new \RuntimeException('PesaPal authentication failed');
            }

            return $response->json('token');
        });
    }

    public function registerIpnUrl(): string
    {
        $token = $this->getAccessToken();
        $callbackUrl = config('pesapal.callback_url');

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/api/URLSetup/RegisterIPN", [
                'url' => $callbackUrl,
                'ipn_notification_type' => 'POST',
            ]);

        return $response->json('ipn_id');
    }

    public function submitOrder(Order $order, string $ipnId): array
    {
        $token = $this->getAccessToken();

        $payload = [
            'id' => $order->reference,
            'currency' => $order->currency,
            'amount' => (float) $order->total,
            'description' => 'Waterlift Energy Order ' . $order->reference,
            'callback_url' => route('orders.confirmation', $order->reference),
            'notification_id' => $ipnId,
            'billing_address' => [
                'email_address' => $order->customer_email,
                'phone_number' => $order->customer_phone,
                'first_name' => $order->customer_name,
            ],
        ];

        $response = Http::withToken($token)
            ->post("{$this->baseUrl}/api/Transactions/SubmitOrderRequest", $payload);

        if (!$response->successful()) {
            Log::error('PesaPal submit order failed', [
                'order' => $order->reference,
                'response' => $response->body(),
            ]);
            throw new \RuntimeException('Failed to submit order to PesaPal');
        }

        return $response->json();
    }

    public function getTransactionStatus(string $orderTrackingId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get("{$this->baseUrl}/api/Transactions/GetTransactionStatus", [
                'orderTrackingId' => $orderTrackingId,
            ]);

        if (!$response->successful()) {
            Log::error('PesaPal status check failed', ['tracking_id' => $orderTrackingId]);
            throw new \RuntimeException('Failed to verify payment status');
        }

        return $response->json();
    }

    public function isPaymentSuccessful(array $statusResponse): bool
    {
        return isset($statusResponse['payment_status_description'])
            && strtolower($statusResponse['payment_status_description']) === 'completed';
    }
}
