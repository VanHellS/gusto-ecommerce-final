<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 
        'customer_name', 
        'address', 
        'payment_method', 
        'shipping_method', 
        'product_name', 
        'quantity', 
        'total_price', 
        'status' // <-- Tambahkan status di sini
    ];
}