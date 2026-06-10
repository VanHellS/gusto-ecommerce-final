@extends('layouts.app')

@section('title', 'Account')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/halaman3_style.css') }}">
    
    <style>
        /* Desain Order Card (Mode Terang - Default) */
        .order-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            background-color: #fff;
            text-align: left;
            transition: background-color 0.3s, border-color 0.3s;
        }
        .order-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .order-header h4 { margin: 0; font-weight: 600; color: #000; }
        .order-header .order-date { font-size: 12px; color: #888; }
        .order-body p { font-size: 13px; color: #555; margin-bottom: 5px; }
        .order-body .order-total { font-size: 14px; font-weight: 700; color: #000; }
        .order-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px dashed #eee; padding-top: 10px; }
        
        .status-badge {
            display: inline-block; padding: 4px 10px; background: #e3f2fd; color: #1976d2; 
            border-radius: 4px; font-size: 12px; font-weight: 600;
        }
        .cancel-btn {
            background: none; border: 1px solid #ff4d4d; color: #ff4d4d; 
            padding: 5px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; 
            cursor: pointer; transition: 0.3s;
        }
        .cancel-btn:hover { background: #ff4d4d; color: #fff; }
        
        .confirm-btn {
            background: #28a745; border: 1px solid #28a745; color: #fff; 
            padding: 5px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; 
            cursor: pointer; transition: 0.3s;
        }
        .confirm-btn:hover { background: #218838; }

        .complete-btn {
            background: #007bff; border: 1px solid #007bff; color: #fff; 
            padding: 5px 12px; border-radius: 4px; font-size: 12px; font-weight: 600; 
            cursor: pointer; transition: 0.3s;
        }
        .complete-btn:hover { background: #0056b3; }

        /* Desain Order Card (Mode Gelap) */
        body.dark-mode .order-card { background-color: #2a2a2a; border-color: #444; }
        body.dark-mode .order-header h4, body.dark-mode .order-body .order-total { color: #ffffff; }
        body.dark-mode .order-header .order-date, body.dark-mode .order-body p { color: #bbbbbb; }
        body.dark-mode .order-footer { border-top-color: #444; }
        body.dark-mode .status-badge { background: #1e3a5f; color: #64b5f6; }
        
        /* Desain Wishlist (Grid Card) */
        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }
        .wishlist-card { border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background-color: #fff; text-decoration: none; color: inherit; transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s, border-color 0.3s; display: flex; flex-direction: column; }
        .wishlist-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .wishlist-card img { width: 100%; height: 180px; object-fit: cover; background-color: #f9f9f9; }
        .wishlist-info { padding: 12px; text-align: left; }
        .wishlist-info h4 { margin: 0 0 5px 0; font-size: 14px; font-weight: 600; color: #000; }
        .wishlist-info p { margin: 0; font-weight: 700; color: #ff4d4d; font-size: 14px; }
        body.dark-mode .wishlist-card { background-color: #2a2a2a; border-color: #444; }
        body.dark-mode .wishlist-card img { background-color: #1a1a1a; }
        body.dark-mode .wishlist-info h4 { color: #ffffff; }
    </style>
@endsection

@section('page_name', 'Account')

@section('content')
<main class="account-dashboard">

    @if(session('success'))
        <div style="background-color: #28a745; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            ✅ {{ session('success') }}
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert("✅ {{ session('success') }}");
            });
        </script>
    @endif

    <div class="account-header">
        <h2>Hi, {{ auth()->user()->username }}</h2>
        <form action="{{ url('/logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="settings-btn" style="border-color: #ff4d4d; color: #ff4d4d; cursor: pointer;">Logout</button>
        </form>
    </div>

    <div class="cards-row">
        <div class="card">
            <h3>Loyalty</h3>
            <p class="status">Non-Member</p>
            <p class="desc">Spend Rp 1,000,000 more to reach Classic Level</p>
        </div>
        <div class="card">
            <h3>My Vouchers</h3>
            <p class="status">No vouchers available</p>
            <p class="desc">You don't have any vouchers at the moment</p>
        </div>
    </div>

    <!-- PISAHKAN DATA ORDER AKTIF DAN SELESAI -->
    @php
        $activeOrders = $orders->where('status', '!=', 'Selesai');
        $completedOrders = $orders->where('status', 'Selesai');
    @endphp

    <div class="tabs-container">
        <div class="tabs-header">
            <div class="tab active" id="btn-orders" onclick="switchTab('orders')">Orders</div>
            <div class="tab" id="btn-completed" onclick="switchTab('completed')">Completed</div>
            <div class="tab" id="btn-wishlist" onclick="switchTab('wishlist')">Wishlist</div>
        </div>
        
        <div class="tab-content" id="content-orders" style="display: block;">
            <h3>My Orders ({{ $activeOrders->count() }})</h3>
            
            @if($activeOrders->isEmpty())
                <p>No Active Orders Found</p>
                <p class="sub">Place an order to see it listed here</p>
            @else
                <div style="text-align: left; margin-top: 20px;">
                    @foreach($activeOrders as $order)
                        <div class="order-card">
                            <div class="order-header">
                                <h4>Order #{{ $order->id }}</h4>
                                <span class="order-date">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="order-body">
                                <p><strong>Product:</strong> {{ $order->product_name }}</p>
                                <p><strong>Method:</strong> {{ $order->payment_method }} ({{ $order->shipping_method }})</p>
                                <p class="order-total">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="order-footer">
                                @if($order->status == 'Lunas')
                                    <span class="status-badge" style="background: #e8f5e9; color: #2e7d32;">✅ Processed</span>
                                @else
                                    <span class="status-badge">⏳ {{ $order->status == 'Menunggu Pembayaran' ? 'Awaiting Payment' : $order->status }}</span>
                                @endif

                                <div style="display: flex; gap: 10px;">
                                    @if($order->status != 'Lunas')
                                        <form action="{{ url('/order/confirm/' . $order->id) }}" method="POST" onsubmit="return confirm('Have you transferred the payment for this order?');">
                                            @csrf
                                            <button type="submit" class="confirm-btn">Confirm Payment</button>
                                        </form>
                                        <form action="{{ url('/order/cancel/' . $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                            @csrf
                                            <button type="submit" class="cancel-btn">Cancel</button>
                                        </form>
                                    @else
                                        <form action="{{ url('/order/complete/' . $order->id) }}" method="POST" onsubmit="return confirm('Have you received this order in good condition?');">
                                            @csrf
                                            <button type="submit" class="complete-btn">Order Received</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="tab-content" id="content-completed" style="display: none;">
            <h3>Completed Orders ({{ $completedOrders->count() }})</h3>
            
            @if($completedOrders->isEmpty())
                <p>No Completed Orders</p>
                <p class="sub">Orders that you have received will appear here.</p>
            @else
                <div style="text-align: left; margin-top: 20px;">
                    @foreach($completedOrders as $order)
                        <div class="order-card" style="opacity: 0.85;"> <div class="order-header">
                                <h4>Order #{{ $order->id }}</h4>
                                <span class="order-date">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="order-body">
                                <p><strong>Product:</strong> {{ $order->product_name }}</p>
                                <p><strong>Method:</strong> {{ $order->payment_method }} ({{ $order->shipping_method }})</p>
                                <p class="order-total">Total: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="order-footer">
                                <span class="status-badge" style="background: #e0e0e0; color: #555;">🎉 Order Completed</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="tab-content" id="content-wishlist" style="display: none;">
            <h3>My Wishlist ({{ $wishlists->count() }})</h3>
            
            @if($wishlists->isEmpty())
                <p>Your Wishlist is Empty</p>
                <p class="sub">Explore our catalog and save your favorite items!</p>
            @else
                <div class="wishlist-grid">
                    @foreach($wishlists as $wish)
                        <a href="{{ url('/product/' . $wish->product->id) }}" class="wishlist-card">
                            <img src="{{ asset('img/' . $wish->product->image) }}" alt="{{ $wish->product->name }}">
                            <div class="wishlist-info">
                                <h4>{{ $wish->product->name }}</h4>
                                <p>Rp {{ number_format($wish->product->price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    function switchTab(tabName) {
        // Hapus status active dari semua tombol tab
        document.getElementById('btn-orders').classList.remove('active');
        document.getElementById('btn-completed').classList.remove('active');
        document.getElementById('btn-wishlist').classList.remove('active');
        
        // Sembunyikan semua konten tab
        document.getElementById('content-orders').style.display = 'none';
        document.getElementById('content-completed').style.display = 'none';
        document.getElementById('content-wishlist').style.display = 'none';
        
        // Aktifkan hanya tab yang di-klik
        document.getElementById('btn-' + tabName).classList.add('active');
        document.getElementById('content-' + tabName).style.display = 'block';
    }
</script>
@endsection