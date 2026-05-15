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
            $alerts = StockAlert::where('product_id', $product->id)
                ->whereNull('notified_at')
                ->get();

            foreach ($alerts as $alert) {
                Mail::to($alert->email)->queue(new StockAlertNotification($product, $alert));
                $alert->update(['notified_at' => now()]);
            }
        }
    }
}
