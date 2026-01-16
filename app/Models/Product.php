<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // 1. Relasi ke Category (PENTING: Ini yang bikin error tadi)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // 2. Relasi ke Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // 3. Relasi ke Varian
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}