<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id', 
        'product_id', 
        'quantity'
    ];

    // Relasi: Setiap item di keranjang itu milik 1 produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}