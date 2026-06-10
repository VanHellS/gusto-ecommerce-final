<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Menampilkan halaman form checkout
    public function index()
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($carts->isEmpty()) {
            return redirect('/cart')->withErrors(['Keranjang Anda kosong!']);
        }

        $subtotal = $carts->sum(function($cart) {
            return $cart->product->price * $cart->quantity;
        });

        return view('checkout', compact('carts', 'subtotal'));
    }

    // Memproses pesanan masuk ke database
    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'address' => 'required',
            'payment_method' => 'required',
            'shipping_method' => 'required',
        ]);

        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        
        if ($carts->isEmpty()) {
            return redirect('/cart');
        }

        // Kalkulasi ulang di backend agar aman
        $subtotal = $carts->sum(function($cart) {
            return $cart->product->price * $cart->quantity;
        });
        
        $shipping_cost = ($request->shipping_method == 'Express') ? 40000 : 20000;
        $total_price = $subtotal + $shipping_cost;

        // Gabungkan semua nama produk di keranjang menjadi satu string teks
        $product_names = $carts->map(function($cart) {
            return $cart->product->name . ' (' . $cart->quantity . 'x)';
        })->implode(', ');

        $total_quantity = $carts->sum('quantity');

        // Simpan ke tabel Orders
        Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'shipping_method' => $request->shipping_method,
            'product_name' => $product_names,
            'quantity' => $total_quantity,
            'total_price' => $total_price,
        ]);

        // Bersihkan keranjang belanja setelah berhasil dicheckout
        Cart::where('user_id', Auth::id())->delete();

        return redirect('/account')->with('success', 'Pembayaran berhasil!');
    }

    // Fungsi untuk membatalkan pesanan
    public function cancel($id)
    {
        // Cari order berdasarkan ID dan pastikan itu milik user yang sedang login
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        
        // Hapus data order dari database
        $order->delete();

        // Kembalikan ke halaman akun dengan pesan sukses
        return redirect()->back()->with('success', 'Pesanan #' . $id . ' berhasil dibatalkan!');
    }

    // Fungsi untuk mengonfirmasi pembayaran
    public function confirm($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        
        $order->status = 'Lunas';
        $order->save();

        return redirect()->back()->with('success', 'Hore! Pembayaran pesanan #' . $id . ' berhasil dikonfirmasi. 🎉');
    }

    // Fungsi untuk menyelesaikan pesanan (Barang sudah diterima)
    public function complete($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        
        $order->status = 'Selesai';
        $order->save();

        return redirect()->back()->with('success', 'Pesanan #' . $id . ' telah diselesaikan. Terima kasih sudah berbelanja! 🌟');
    }
}