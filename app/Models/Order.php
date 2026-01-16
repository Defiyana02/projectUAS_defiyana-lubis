<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_date',
        'customer_id', // Ganti customer_name jadi ini
        'product_id',
        'quantity',
        'total_price',
        'status'
    ];

    // Relasi ke Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke Customer (TAMBAHKAN INI)
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}