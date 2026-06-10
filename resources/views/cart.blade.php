@extends('layouts.app')

@section('title', 'Cart')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/halaman4_style.css') }}">
@endsection

@section('page_name', 'Cart')

@section('content')
<main class="container">
    <h1 class="page-title">Cart</h1>
    
    <div id="empty-cart-message" class="empty-cart" style="{{ count($carts) == 0 ? 'display: block;' : 'display: none;' }}">
        <img src="{{ asset('img/cart.png') }}" alt="Empty Cart">
        <h3>Keranjang Anda Kosong</h3>
        <p>Anda belum memasukkan produk apapun ke dalam keranjang.</p>
        <a href="{{ url('/catalog') }}">
            <button type="button" class="checkout-btn">Belanja Sekarang</button>
        </a>
    </div>

    <div id="cart-items-wrapper">
        @foreach($carts as $item)
            <section class="cart-item" id="item-{{ $item->id }}">
                <div class="item-left">
                    <a href="{{ url('/product/' . $item->product->id) }}" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 20px;">
                        <div class="img-box">
                            <img src="{{ asset('img/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                        </div>
                        <div class="item-details">
                            <h3>{{ $item->product->name }}</h3>
                            <p class="price-big">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                </div>
                <div class="item-right">
                    <div class="action-links">
                        <form action="{{ url('/cart/update/' . $item->id) }}" method="POST" onsubmit="updateCartAJAX(event, this)">
                            @csrf
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" style="background: none; border: none; color: red; font-weight: 600; cursor: pointer;">Remove</button>
                        </form>
                    </div>
                    <div class="qty-control">
                        <form action="{{ url('/cart/update/' . $item->id) }}" method="POST" onsubmit="updateCartAJAX(event, this)" style="display: inline;">
                            @csrf
                            <input type="hidden" name="action" value="minus">
                            <button type="submit">-</button>
                        </form>
                        
                        <span id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                        
                        <form action="{{ url('/cart/update/' . $item->id) }}" method="POST" onsubmit="updateCartAJAX(event, this)" style="display: inline;">
                            @csrf
                            <input type="hidden" name="action" value="plus">
                            <button type="submit">+</button>
                        </form>
                    </div>
                </div>
            </section>
        @endforeach
    </div>
</main>

<section class="total-bar" id="total-bar" style="{{ count($carts) > 0 ? 'display: block;' : 'display: none;' }}">
    <div class="total-inner">
        <div class="total-left" id="total-text">Total Price ({{ $carts->sum('quantity') }} items)</div>
        <div class="total-right">
            <span class="final-price" id="final-price">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</span>
            <a href="{{ url('/checkout') }}">
                <button type="button" class="checkout-btn">Checkout</button>
            </a>
        </div>
    </div>
</section>

<script>
    // Fungsi anti-badai yang akan dipanggil langsung oleh form saat tombol diklik
    function updateCartAJAX(event, formElement) {
        event.preventDefault(); // KUNCI UTAMA: Cegah form agar tidak refresh layar!

        const url = formElement.action;
        const formData = new FormData(formElement);
        formData.append('is_ajax', '1'); // Penanda untuk Controller

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // 1. Update angka item spesifik
                if (data.item_quantity > 0) {
                    const qtyEl = document.getElementById('qty-' + data.item_id);
                    if(qtyEl) qtyEl.innerText = data.item_quantity;
                } else {
                    const itemEl = document.getElementById('item-' + data.item_id);
                    if(itemEl) itemEl.remove();
                }

                // 2. Update tulisan total di bawah
                const totalText = document.getElementById('total-text');
                if (totalText) totalText.innerText = 'Total Price (' + data.cart_total_quantity + ' items)';
                
                // 3. Update total harga
                const finalPrice = document.getElementById('final-price');
                if (finalPrice) finalPrice.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.cart_total_price);

                // 4. Update angka notifikasi bulat di Navbar atas
                const cartBadge = document.querySelector('.cart-badge');
                if (cartBadge) {
                    if (data.cart_total_quantity > 0) {
                        cartBadge.style.display = 'block';
                        cartBadge.innerText = data.cart_total_quantity;
                    } else {
                        cartBadge.style.display = 'none';
                    }
                }

                // 5. Cek apakah keranjang jadi kosong tak bersisa
                if (data.cart_total_quantity === 0) {
                    const emptyMsg = document.getElementById('empty-cart-message');
                    const totalBar = document.getElementById('total-bar');
                    if(emptyMsg) emptyMsg.style.display = 'block';
                    if(totalBar) totalBar.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            // Kalau Javascript gagal (misal koneksi putus), biarkan form jalan normal secara manual
            formElement.submit(); 
        });
    }
</script>
@endsection