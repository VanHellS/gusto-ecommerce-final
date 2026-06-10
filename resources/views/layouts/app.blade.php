<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GUSTO - @yield('title', 'Toko Baju')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/halaman1_style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/features.css') }}">
    
    @yield('styles') </head>

<body>

    <header class="navbar">
        <div class="nav-left">
            <a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt="Gusto Logo" class="logo"></a>
        </div>
        <div class="nav-center">
            <h2>@yield('page_name', 'Product')</h2>
        </div>
        <div class="nav-right">
            <button id="dark-mode-toggle" class="dark-mode-btn">🌙</button>
            <a href="{{ url('/catalog') }}"><img src="{{ asset('img/search.png') }}" alt="Search" class="icon"></a>
            
            <div class="cart-wrapper">
                <a href="{{ auth()->check() ? url('/cart') : url('/login') }}">
                    <img src="{{ asset('img/cart.png') }}" alt="Cart" class="icon">
                </a>
                @auth
                    @php 
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); 
                    @endphp
                    @if($cartCount > 0)
                        <span class="cart-badge" style="display: block;">{{ $cartCount }}</span>
                    @endif
                @endauth
            </div>

            <a href="{{ auth()->check() ? url('/account') : url('/login') }}"><img src="{{ asset('img/profile.png') }}" alt="Profile" class="icon"></a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer-dark">
        <div class="footer-sec">
            <p>Payment Method</p>
            <img src="{{ asset('img/payment.png') }}" alt="Payment" class="pay-img">
        </div>
        <div class="footer-sec">
            <p>Shipment Method</p>
            <img src="{{ asset('img/shipment.png') }}" alt="Shipment" class="ship-img">
        </div>
    </footer>

    <script src="{{ asset('js/darkmode.js') }}"></script>
    <script src="{{ asset('js/rating.js') }}"></script>
    @yield('scripts') </body>
</html>