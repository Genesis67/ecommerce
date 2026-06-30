<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'compare_price',   // NEW
        'stock_quantity',  // NEW
        'is_featured',     // NEW
        'is_active',       // NEW
        'images',          // NEW
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'images' => 'array',
    ];

    // Relationship
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Check if product is on sale
    public function isOnSale(): bool
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    // Get discount percentage
    public function getDiscountPercentageAttribute(): int
    {
        if (!$this->isOnSale()) {
            return 0;
        }
        
        return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    // Format price for display
    public function getFormattedPriceAttribute(): string
    {
        return '₦' . number_format($this->price, 2);
    }

      // Get first image
    public function getFirstImageAttribute()
    {
        if ($this->images && count($this->images) > 0) {
            return $this->images[0];
        }
        return null;
    }
   // Check if product has images
    public function hasImages(): bool
    {
        return $this->images && count($this->images) > 0;
    }

    // Get all images with full URLs
public function getImageUrlsAttribute()
{
    if (!$this->hasImages()) {
        return [];
    }
    
    return array_map(function ($image) {
        return asset('storage/' . $image);
    }, $this->images);
}
// app/Models/Product.php

protected static function boot()
{
    parent::boot();

    static::creating(function ($product) {
        if (empty($product->slug)) {
            $product->slug = Str::slug($product->name);
        }
    });
}
}