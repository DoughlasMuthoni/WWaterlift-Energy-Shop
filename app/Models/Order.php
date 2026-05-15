<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'shipping_address', 'subtotal', 'shipping_cost', 'total', 'currency',
        'status', 'pesapal_order_tracking_id', 'pesapal_merchant_reference',
        'ga4_purchase_sent', 'internal_notes', 'installation_requested', 'installation_notes',
    ];

    protected $casts = [
        'shipping_address'       => 'array',
        'subtotal'               => 'decimal:2',
        'shipping_cost'          => 'decimal:2',
        'total'                  => 'decimal:2',
        'ga4_purchase_sent'      => 'boolean',
        'installation_requested' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function toGa4Items(): array
    {
        return $this->items->map(fn ($item) => [
            'item_id' => $item->product_sku,
            'item_name' => $item->product_name,
            'price' => (float) $item->unit_price,
            'quantity' => $item->quantity,
            'currency' => $this->currency,
        ])->toArray();
    }

    public static function generateReference(): string
    {
        return 'WE-' . strtoupper(uniqid());
    }
}
