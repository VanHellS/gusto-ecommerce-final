@extends('layouts.app')

@section('title', 'Checkout')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout_style.css') }}">
@endsection

@section('page_name', 'Checkout')

@section('content')
<main class="checkout-container">
    <h1 class="checkout-title">Checkout</h1>
    
    <form action="{{ url('/checkout/process') }}" method="POST">
        @csrf
        <section class="checkout-card">
            <h2>Data Pelanggan</h2>
            <input type="text" name="customer_name" placeholder="Nama Lengkap" required>
            <textarea name="address" rows="4" placeholder="Alamat Lengkap" required></textarea>
        </section>
        
        <section class="checkout-card">
            <h2>Produk ({{ $carts->sum('quantity') }} items)</h2>
            @foreach($carts as $item)
                <div class="product-checkout" style="margin-bottom: 15px;">
                    <img src="{{ asset('img/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                    <div class="product-info">
                        <h3>{{ $item->product->name }}</h3>
                        <p>Qty : {{ $item->quantity }}</p>
                        <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="checkout-card">
            <h2>Opsi Pengiriman</h2>
            <div class="shipping-option">
                <label class="shipping-item">
                    <input type="radio" name="shipping_method" value="Hemat" checked>
                    <div>
                        <h3>Hemat</h3>
                        <p>Estimasi 3 - 5 Hari</p>
                    </div>
                    <span>Rp 20.000</span>
                </label>

                <label class="shipping-item">
                    <input type="radio" name="shipping_method" value="Express">
                    <div>
                        <h3>Express</h3>
                        <p>Estimasi 1 Hari</p>
                    </div>
                    <span>Rp 40.000</span>
                </label>
            </div>
        </section>

        <section class="checkout-card">
            <h2>Metode Pembayaran</h2>
            <div class="payment-methods">
                <label>
                    <input type="radio" name="payment_method" value="Transfer Bank" checked onchange="showPaymentOptions()">
                    Transfer Bank
                </label>
                <label>
                    <input type="radio" name="payment_method" value="E-Wallet" onchange="showPaymentOptions()">
                    E-Wallet
                </label>
                <label>
                    <input type="radio" name="payment_method" value="COD" onchange="showPaymentOptions()">
                    COD
                </label>
            </div>

            <div id="bank-options" class="payment-options">
                <select name="bank_name">
                    <option value="BCA">BCA</option>
                    <option value="BRI">BRI</option>
                    <option value="BNI">BNI</option>
                    <option value="Mandiri">Mandiri</option>
                </select>
            </div>

            <div id="ewallet-options" class="payment-options" style="display:none;">
                <select name="ewallet_name">
                    <option value="OVO">OVO</option>
                    <option value="DANA">DANA</option>
                    <option value="GoPay">GoPay</option>
                    <option value="ShopeePay">ShopeePay</option>
                </select>
            </div>
        </section>

        <section class="checkout-card">
            <h2>Rincian Pembayaran</h2>
            <div class="payment-detail">
                <p>Subtotal</p>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="payment-detail">
                <p>Ongkir</p>
                <span id="shipping-price">Rp 20.000</span>
            </div>
            <div class="payment-detail total">
                <p>Total</p>
                <span id="total-price">Rp {{ number_format($subtotal + 20000, 0, ',', '.') }}</span>
            </div>
        </section>
        
        <button type="submit" class="pay-btn">Confirm Checkout</button>
    </form>
</main>
@endsection

@section('scripts')
<script>
    function showPaymentOptions(){
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const bankOptions = document.getElementById('bank-options');
        const ewalletOptions = document.getElementById('ewallet-options');

        if(paymentMethod === "Transfer Bank"){
            bankOptions.style.display = "block";
            ewalletOptions.style.display = "none";
        } else if(paymentMethod === "E-Wallet"){
            bankOptions.style.display = "none";
            ewalletOptions.style.display = "block";
        } else{
            bankOptions.style.display = "none";
            ewalletOptions.style.display = "none";
        }
    }

    // Kalkulasi ongkir dinamis di frontend (hanya untuk tampilan visual, perhitungan asli tetap di backend agar aman)
    const subtotal = {{ $subtotal }};
    const shippingOptions = document.querySelectorAll('input[name="shipping_method"]');
    const shippingPriceDisplay = document.getElementById('shipping-price');
    const totalPriceDisplay = document.getElementById('total-price');

    shippingOptions.forEach(option => {
        option.addEventListener('change', () => {
            const cost = (option.value === "Express") ? 40000 : 20000;
            
            shippingPriceDisplay.innerText = 'Rp ' + cost.toLocaleString('id-ID');
            totalPriceDisplay.innerText = 'Rp ' + (subtotal + cost).toLocaleString('id-ID');
        });
    });
</script>
@endsection