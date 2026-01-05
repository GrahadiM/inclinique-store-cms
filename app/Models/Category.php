<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'is_active',
        'parent_id'
    ];

    // Eager load products count
    protected $withCount = ['products'];

    // Relationship dengan Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relationship parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relationship child categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Scope untuk active categories
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk main categories (no parent)
    public function scopeMainCategories($query)
    {
        return $query->whereNull('parent_id');
    }
}
