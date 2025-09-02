<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'thickness_options', // JSON: [1, 2, 3, 5, 10]
        'base_price_per_m2',
        'cutting_price_per_meter',
        'min_thickness',
        'max_thickness',
        'density', // kg/m3
        'properties', // JSON: propriétés spécifiques
        'image',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'thickness_options' => 'array',
        'properties' => 'array',
        'is_active' => 'boolean',
        'base_price_per_m2' => 'decimal:2',
        'cutting_price_per_meter' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
