<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $products = Product::take(6)->get(); // Tampilkan 6 produk saja di Home
        return view('home', compact('products'));
    }

    // Fungsi untuk halaman Katalog
    public function catalog()
    {
        $products = Product::all(); // Ambil semua produk
        return view('catalog', compact('products'));
    }

    // Fungsi untuk halaman Detail Produk berdasarkan ID
    public function productDetail($id)
    {
        $product = Product::findOrFail($id); // Cari produk, jika tidak ada munculkan 404
        return view('product', compact('product'));
    }

    public function account()
    {
        $orders = \App\Models\Order::where('user_id', auth()->id())->latest()->get();
        // Ambil data wishlist
        $wishlists = \App\Models\Wishlist::with('product')->where('user_id', auth()->id())->latest()->get();
        
        return view('account', compact('orders', 'wishlists'));
    }
}