<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function toggle($productId)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->first();

        if ($wishlist) {
            $wishlist->delete(); // Jika sudah di-wishlist, maka hapus
            return redirect()->back()->with('success', 'Produk dihapus dari Wishlist 🤍');
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $productId
            ]); // Jika belum, tambahkan
            return redirect()->back()->with('success', 'Produk disimpan ke Wishlist ❤️');
        }
    }
}