@extends('layouts.app')

@section('title', $product->name)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/produk_style.css') }}">
    
    <style>
        /* CSS Rahasia untuk Efek Hover Bintang tanpa JavaScript */
        .star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .star-rating input[type="radio"] { display: none; }
        .star-rating label { 
            color: #ccc; 
            font-size: 30px; 
            padding: 0 2px; 
            cursor: pointer; 
            transition: 0.2s; 
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input[type="radio"]:checked ~ label {
            color: #FFD700; /* Warna Emas untuk Bintang Aktif */
        }
    </style>
@endsection

@section('page_name', 'Product Detail')

@section('content')
<main class="product-detail-container">
    <div class="product-image-col">
        <img src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}">
    </div>

    <div class="product-info-col">
        <div class="product-badges">
            <span class="badge">PRE ORDER</span>
            <span class="badge light">New</span>
        </div>

        <h1 class="product-title">{{ $product->name }}</h1>

        <div class="product-prices">
            @if($product->old_price)
                <span class="old-price">Rp {{ number_format($product->old_price, 0, ',', '.') }}</span>
            @endif
            <span class="new-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
        </div>

        <div class="coupon-banner">
            <div class="coupon-info">
                <h4>🎫 You have 3 Discount available</h4>
                <p>Use a coupon now for even better deals!</p>
            </div>
            <div class="arrow">></div>
        </div>

        <div class="product-description">
            <p>{{ $product->description }}</p>
        </div>

        @if(session('success'))
            <div style="background-color: #28a745; color: white; padding: 12px; border-radius: 8px; margin-bottom: 15px; text-align: center; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        <!-- BLOK RATING BINTANG -->
        <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
            <h4 style="margin: 0 0 5px 0;">Rating Produk ({{ $product->average_rating }} / 5.0)</h4>
            
            @auth
                @php
                    // Mengecek rating dari user yang sedang login (jika sudah pernah rate)
                    $userRating = \App\Models\Rating::where('user_id', auth()->id())->where('product_id', $product->id)->value('rating') ?? 0;
                @endphp
                <!-- Form otomatis submit saat bintang di-klik berkat perintah "onchange" -->
                <form action="{{ url('/product/rate/' . $product->id) }}" method="POST">
                    @csrf
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" onchange="this.form.submit()" {{ $userRating == 5 ? 'checked' : '' }}><label for="star5" title="5 stars">★</label>
                        <input type="radio" id="star4" name="rating" value="4" onchange="this.form.submit()" {{ $userRating == 4 ? 'checked' : '' }}><label for="star4" title="4 stars">★</label>
                        <input type="radio" id="star3" name="rating" value="3" onchange="this.form.submit()" {{ $userRating == 3 ? 'checked' : '' }}><label for="star3" title="3 stars">★</label>
                        <input type="radio" id="star2" name="rating" value="2" onchange="this.form.submit()" {{ $userRating == 2 ? 'checked' : '' }}><label for="star2" title="2 stars">★</label>
                        <input type="radio" id="star1" name="rating" value="1" onchange="this.form.submit()" {{ $userRating == 1 ? 'checked' : '' }}><label for="star1" title="1 star">★</label>
                    </div>
                </form>
            @else
                <!-- Tampilan Bintang Biasa Jika Belum Login -->
                <div style="color: #FFD700; font-size: 20px;">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($product->average_rating)) 
                            ★ 
                        @else 
                            <span style="color: #ccc;">★</span> 
                        @endif
                    @endfor
                    <span style="font-size: 14px; color: #888;">({{ $product->ratings->count() }} ulasan)</span>
                </div>
                <p style="font-size: 12px; color: #888; margin-top: 5px;"><a href="{{ url('/login') }}" style="color: #ff4d4d; font-weight: 600;">Log in</a> untuk memberi rating.</p>
            @endauth
        </div>

        <!-- TOMBOL CART & WISHLIST -->
        @auth
            @php
                // Mengecek apakah produk ini sudah ada di wishlist user
                $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists();
            @endphp
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <form action="{{ url('/cart/add/' . $product->id) }}" method="POST" style="flex: 1;">
                    @csrf
                    <button type="submit" class="add-to-cart-btn" style="width: 100%;">Add to Cart</button>
                </form>

                <form action="{{ url('/wishlist/toggle/' . $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" style="height: 100%; padding: 0 20px; font-size: 20px; cursor: pointer; border-radius: 8px; transition: 0.3s;
                                  background-color: {{ $inWishlist ? '#ff4d4d' : 'transparent' }}; 
                                  border: 2px solid #ff4d4d;" 
                            title="{{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                        
                        {{ $inWishlist ? '🤍' : '❤️' }}
                        
                    </button>
                </form>
            </div>
        @else
            <a href="{{ url('/login') }}" style="text-decoration: none;">
                <button type="button" class="add-to-cart-btn" style="width: 100%;">Login to Buy / Wishlist</button>
            </a>
        @endauth
    </div>
</main>
@endsection