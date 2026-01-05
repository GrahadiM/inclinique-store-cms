<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'cost_price',
        'discount_price',
        'profit_margin',
        'stock',
        'sku',
        'barcode',
        'brand',
        'skin_type',
        'ingredients',
        'benefits',
        'how_to_use',
        'warnings',
        'weight',
        'dimensions',
        'image',
        'gallery',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'category_id'
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'weight' => 'decimal:2'
    ];

    // Relationship dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor untuk display price
    public function getDisplayPriceAttribute()
    {
        return $this->discount_price ? $this->discount_price : $this->price;
    }

    // Check if product is on sale
    public function getIsOnSaleAttribute()
    {
        return !is_null($this->discount_price) && $this->discount_price > 0;
    }

    // Get discount percentage
    public function getDiscountPercentageAttribute()
    {
        if ($this->is_on_sale && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }

    // Get profit amount
    public function getProfitAttribute()
    {
        $sellingPrice = $this->discount_price ?: $this->price;
        if ($this->cost_price && $sellingPrice > 0) {
            return $sellingPrice - $this->cost_price;
        }
        return null;
    }

    // Get stock status
    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'out_of_stock';
        } elseif ($this->stock < 10) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }

    // Get formatted weight
    public function getFormattedWeightAttribute()
    {
        if ($this->weight) {
            if ($this->weight >= 1000) {
                return round($this->weight / 1000, 2) . ' kg';
            }
            return $this->weight . ' gram';
        }
        return 'N/A';
    }

    // Scope untuk produk aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk produk featured
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Scope untuk produk dengan diskon
    public function scopeOnSale($query)
    {
        return $query->whereNotNull('discount_price')
                    ->where('discount_price', '>', 0)
                    ->whereColumn('discount_price', '<', 'price');
    }

    // Scope untuk low stock
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->where('stock', '<', $threshold)
                    ->where('stock', '>', 0);
    }

    // Scope untuk out of stock
    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    // Scope untuk by skin type
    public function scopeBySkinType($query, $skinType)
    {
        return $query->where('skin_type', $skinType);
    }

    // Scope untuk by category
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Scope untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('short_description', 'like', "%{$search}%");
        });
    }
}
