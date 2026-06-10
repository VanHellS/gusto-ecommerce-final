<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController; // Controller baru untuk checkout

// Rute Publik (Bisa diakses siapa saja)
Route::get('/', [PageController::class, 'home']);
Route::get('/catalog', [PageController::class, 'catalog']);
Route::get('/product/{id}', [PageController::class, 'productDetail']);

// Rute Khusus Tamu (Belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Khusus Pengguna (Sudah login)
Route::middleware('auth')->group(function () {
    // Akun & Logout
    Route::get('/account', [PageController::class, 'account']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Keranjang
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add/{id}', [CartController::class, 'add']);
    Route::post('/cart/update/{id}', [CartController::class, 'update']);

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout/process', [CheckoutController::class, 'process']);

    // Checkout & Order
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout/process', [CheckoutController::class, 'process']);
    
    // Rute baru untuk Cancel Order
    Route::post('/order/cancel/{id}', [CheckoutController::class, 'cancel']);

    Route::post('/order/confirm/{id}', [CheckoutController::class, 'confirm']);

    // Rute Wishlist
    Route::post('/wishlist/toggle/{id}', [\App\Http\Controllers\WishlistController::class, 'toggle']);

    Route::post('/order/complete/{id}', [CheckoutController::class, 'complete']);

    // Rute Submit Rating
    Route::post('/product/rate/{id}', function(\Illuminate\Http\Request $request, $id) {
        \App\Models\Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'product_id' => $id], // Jika user ini sudah rate, maka akan diupdate (bukan nambah data ganda)
            ['rating' => $request->rating]
        );
        return redirect()->back()->with('success', 'Terima kasih atas rating-nya! ⭐');
    });
});