<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'brand', 'short_description',
        'description', 'price', 'compare_at_price', 'stock_status', 'stock_quantity',
        'primary_image_path', 'is_featured', 'is_active',
        'meta_title', 'meta_description', 'sort_order',
    ];

    protected $casts = [
        'price'            => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'is_featured'      => 'boolean',
        'is_active'        => 'boolean',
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

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->where('is_approved', true)->latest();
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class);
    }

    public function approvedQuestions(): HasMany
    {
        return $this->hasMany(ProductQuestion::class)
            ->where('is_approved', true)
            ->where('is_answered', true)
            ->latest();
    }

    public function averageRating(): float
    {
        return round($this->reviews()->where('is_approved', true)->avg('rating') ?? 0, 1);
    }

    public function reviewCount(): int
    {
        return $this->reviews()->where('is_approved', true)->count();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isInStock(): bool
    {
        return $this->stock_status === 'in_stock';
    }

    public function hasDiscount(): bool
    {
        return $this->compare_at_price && $this->compare_at_price > $this->price;
    }

    public function discountPercentage(): int
    {
        if (! $this->hasDiscount()) return 0;
        return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    public function formattedPrice(): string
    {
        return 'KES ' . number_format($this->price, 0);
    }

    public function formattedCompareAtPrice(): string
    {
        return 'KES ' . number_format($this->compare_at_price, 0);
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
