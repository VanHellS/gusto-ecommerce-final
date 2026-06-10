<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Baju Baru Alhamdulillah',
            'description' => 'Baju keren untuk momen spesial.',
            'price' => 123456,
            'old_price' => 654321,
            'image' => 'product.png',
            'stock' => 10
        ]);

        Product::create([
            'name' => 'Gusto Retro Jersey',
            'description' => 'Jersey dengan desain Y2K klasik.',
            'price' => 250000,
            'old_price' => 300000,
            'image' => 'product.png',
            'stock' => 5
        ]);

        Product::create([
            'name' => 'Casual Basic Tee',
            'description' => 'Kaos polos nyaman untuk sehari-hari.',
            'price' => 99000,
            'old_price' => null, // Tidak ada diskon
            'image' => 'product.png',
            'stock' => 20
        ]);
    }
}