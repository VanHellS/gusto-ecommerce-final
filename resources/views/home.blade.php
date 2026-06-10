@extends('layouts.app')

@section('title', 'Home')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/halaman1_style.css') }}">
    
    <style>
        /* CSS Khusus Preview Rating di Halaman Utama */
        .preview-star-rating {
            display: inline-flex;
            flex-direction: row-reverse;
            justify-content: flex-start;
        }
        .preview-star-rating input[type="radio"] { display: none; }
        .preview-star-rating label { 
            color: #e0e0e0; 
            font-size: 22px; 
            padding: 0 2px; 
            cursor: pointer; 
            transition: 0.2s; 
        }
        .preview-star-rating label:hover,
        .preview-star-rating label:hover ~ label,
        .preview-star-rating input[type="radio"]:checked ~ label {
            color: #FFD700;
        }
        .product-rating-preview {
            margin: 8px 0;
            text-align: left;
        }
    </style>
@endsection

@section('content')
    <section class="hero">
        <img src="{{ asset('img/banner.jpg') }}" alt="Hero Banner">
    </section>

    <section class="product-showcase">
        @foreach ($products as $product)
            <div class="product-item">
                <a href="{{ url('/product/' . $product->id) }}" style="text-decoration: none; color: inherit;">
                    <img src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}">
                    <h4>{{ $product->name }}</h4>
                </a>
                
                <!-- BLOK PREVIEW RATING INTERAKTIF (HALAMAN UTAMA) -->
                <div class="product-rating-preview">
                    @auth
                        @php
                            // Mengecek rating dari user yang sedang login
                            $userRating = \App\Models\Rating::where('user_id', auth()->id())->where('product_id', $product->id)->value('rating') ?? 0;
                        @endphp
                        
                        <form action="{{ url('/product/rate/' . $product->id) }}" method="POST" style="margin: 0;">
                            @csrf
                            <div class="preview-star-rating">
                                <!-- ID diberi awalan 'h-star' (Home) agar unik dan tidak bentrok -->
                                <input type="radio" id="h-star5-{{ $product->id }}" name="rating" value="5" onchange="this.form.submit()" {{ $userRating == 5 ? 'checked' : '' }}><label for="h-star5-{{ $product->id }}" title="5 stars">★</label>
                                <input type="radio" id="h-star4-{{ $product->id }}" name="rating" value="4" onchange="this.form.submit()" {{ $userRating == 4 ? 'checked' : '' }}><label for="h-star4-{{ $product->id }}" title="4 stars">★</label>
                                <input type="radio" id="h-star3-{{ $product->id }}" name="rating" value="3" onchange="this.form.submit()" {{ $userRating == 3 ? 'checked' : '' }}><label for="h-star3-{{ $product->id }}" title="3 stars">★</label>
                                <input type="radio" id="h-star2-{{ $product->id }}" name="rating" value="2" onchange="this.form.submit()" {{ $userRating == 2 ? 'checked' : '' }}><label for="h-star2-{{ $product->id }}" title="2 stars">★</label>
                                <input type="radio" id="h-star1-{{ $product->id }}" name="rating" value="1" onchange="this.form.submit()" {{ $userRating == 1 ? 'checked' : '' }}><label for="h-star1-{{ $product->id }}" title="1 star">★</label>
                            </div>
                        </form>

                        <div style="font-size: 11px; color: #888; margin-top: 2px;">
                            Rata-rata: ⭐ {{ $product->average_rating ?? 0 }} ({{ $product->ratings ? $product->ratings->count() : 0 }})
                            @if($userRating > 0)
                                <br><span style="color: #28a745; font-weight: 600;">✅ Rating kamu: {{ $userRating }} Bintang</span>
                            @endif
                        </div>
                    @else
                        <!-- Tampilan Bintang Biasa Jika Belum Login -->
                        <div style="color: #FFD700; font-size: 18px; line-height: 1;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($product->average_rating ?? 0)) 
                                    ★ 
                                @else 
                                    <span style="color: #e0e0e0;">★</span> 
                                @endif
                            @endfor
                        </div>
                        <div style="font-size: 11px; color: #888; margin-top: 2px;">
                            Rata-rata: ⭐ {{ $product->average_rating ?? 0 }} ({{ $product->ratings ? $product->ratings->count() : 0 }})
                        </div>
                    @endauth
                </div>
                
                @if($product->old_price)
                    <span class="old-price">Rp {{ number_format($product->old_price, 0, ',', '.') }}</span>
                @endif
                
                <p class="new-price" style="margin-top: 5px;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </section>
@endsection