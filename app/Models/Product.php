<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'price',
        'sale_price',
        'description',
        'specs',
        'video_url',
        'is_featured',
        'is_flash_sale',
        'flash_sale_end',
        'rating',
        'rating_count',
    ];

    protected $casts = [
        'specs' => 'array',
        'is_featured' => 'boolean',
        'is_flash_sale' => 'boolean',
        'flash_sale_end' => 'datetime',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true)->withDefault([
            'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000'
        ]);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getEffectivePriceAttribute()
    {
        return $this->is_flash_sale && $this->sale_price ? $this->sale_price : ($this->sale_price ?? $this->price);
    }

    public function getTotalStockAttribute()
    {
        return $this->variants->sum('stock');
    }
}
