<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Menampilkan halaman keranjang
    public function index()
    {
        // Ambil semua isi keranjang milik user yang sedang login beserta data produknya
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        
        // Hitung total harga
        $total = $carts->sum(function($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return view('cart', compact('carts', 'total'));
    }

    // Menambah produk ke keranjang
    public function add($productId)
    {
        $cart = Cart::where('user_id', Auth::id())->where('product_id', $productId)->first();

        if ($cart) {
            $cart->increment('quantity'); // Jika sudah ada, tambah jumlahnya
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => 1
            ]); // Jika belum, buat baru
        }

        // Tetap di halaman produk setelah add to cart
        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang! ✓');
    }

    // Update jumlah (plus/minus/remove) dengan AJAX (Tanpa Refresh)
    public function update(Request $request, $id)
    {
        $cart = Cart::with('product')->where('user_id', Auth::id())->findOrFail($id);

        // Logika manual agar variabel $cart langsung mendapat angka terbaru
        if ($request->action == 'plus') {
            $cart->quantity += 1;
            $cart->save();
        } elseif ($request->action == 'minus') {
            if ($cart->quantity > 1) {
                $cart->quantity -= 1;
                $cart->save();
            } else {
                $cart->delete();
            }
        } elseif ($request->action == 'remove') {
            $cart->delete();
        }

        // Kalkulasi ulang total dari seluruh isi keranjang
        $allCarts = Cart::with('product')->where('user_id', Auth::id())->get();
        $totalPrice = $allCarts->sum(function($item) {
            return $item->product->price * $item->quantity;
        });
        $totalQuantity = $allCarts->sum('quantity');

        // Balasan JSON untuk Javascript
        if ($request->wantsJson() || $request->ajax() || $request->has('is_ajax')) {
            return response()->json([
                'success' => true,
                'item_id' => $id,
                'item_quantity' => $cart->exists ? $cart->quantity : 0,
                'cart_total_price' => $totalPrice,
                'cart_total_quantity' => $totalQuantity
            ]);
        }

        return redirect()->back();
    }
}