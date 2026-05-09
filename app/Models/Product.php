<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'brand', 'short_description',
        'description', 'price', 'stock_status', 'stock_quantity',
        'primary_image_path', 'is_featured', 'is_active',
        'meta_title', 'meta_description', 'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isInStock(): bool
    {
        return $this->stock_status === 'in_stock';
    }

    public function formattedPrice(): string
    {
        return 'KES ' . number_format($this->price, 0);
    }

    public function toGa4Item(int $quantity = 1): array
    {
        return [
            'item_id' => $this->sku,
            'item_name' => $this->name,
            'item_brand' => $this->brand ?? '',
            'item_category' => $this->category?->name ?? '',
            'price' => (float) $this->price,
            'quantity' => $quantity,
            'currency' => 'KES',
        ];
    }
}
