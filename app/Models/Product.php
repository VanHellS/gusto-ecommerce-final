<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'old_price', 
        'image', 
        'stock'
    ];

    // Relasi ke tabel ratings
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // Fungsi otomatis penghitung rata-rata bintang
    public function getAverageRatingAttribute()
    {
        $avg = $this->ratings()->avg('rating');
        return $avg ? round($avg, 1) : 0; // Membulatkan jadi 1 angka di belakang koma (cth: 4.5)
    }
}
