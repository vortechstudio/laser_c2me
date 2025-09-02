<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'user_id',
        'name',
        'description',
        'thickness',
        'dimensions', // JSON: {width, height, area}
        'cutting_length', // mètres linéaires de découpe
        'quantity',
        'dxf_file_path',
        'preview_image_path',
        'calculated_price',
        'status', // draft, quoted, confirmed, in_production, completed
        'notes'
    ];

    protected $casts = [
        'dimensions' => 'array',
        'calculated_price' => 'decimal:2',
        'thickness' => 'decimal:2',
        'cutting_length' => 'decimal:2'
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Calcul automatique du prix
    public function calculatePrice()
    {
        $materialCost = $this->dimensions['area'] * $this->material->base_price_per_m2;
        $cuttingCost = $this->cutting_length * $this->material->cutting_price_per_meter;

        return ($materialCost + $cuttingCost) * $this->quantity;
    }
}
