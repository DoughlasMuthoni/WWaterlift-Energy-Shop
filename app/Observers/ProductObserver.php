<?php

namespace App\Observers;

use App\Mail\StockAlertNotification;
use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Support\Facades\Mail;

class ProductObserver
{
    public function updated(Product $product): void
    {
        if ($product->wasChanged('stock_status') && $product->stock_status === 'in_stock') {
            $product->loadMissing('category');

            $alerts = StockAlert::where('product_id', $product->id)
                ->whereNull('notified_at')
                ->get();

            foreach ($alerts as $alert) {
                try {
                    Mail::to($alert->email)->send(new StockAlertNotification($product, $alert));
                    $alert->update(['notified_at' => now()]);
                } catch (\Throwable $e) {
                    \Log::error('Stock alert email failed for ' . $alert->email . ': ' . $e->getMessage());
                }
            }
        }
    }
}
