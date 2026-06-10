@extends('layouts.app')

@section('title', 'Login & Register')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/login_style.css') }}">
@endsection

@section('page_name', 'Account')

@section('content')
<main class="login-container">
    <div class="form-box">
        <div class="button-box">
            <div id="btn-active"></div>
            <button type="button" id="tgl-login" class="toggle-btn btn-white-text btn-dark-text" onclick="switchForm('login')">Log In</button>
            <button type="button" id="tgl-register" class="toggle-btn" onclick="switchForm('register')">Register</button>
        </div>

        <!-- FORM LOGIN -->
        <form id="login-form" action="{{ url('/login') }}" method="POST" class="input-group" style="left: 0%;">
            @csrf
            
            <!-- Pesan Error Dipindah ke DALAM Form -->
            @if ($errors->any())
                <div style="color: #ff4d4d; text-align: center; margin-bottom: 15px; font-size: 13px; font-weight: 600; line-height: 1.4;">
                    {{ $errors->first() }}
                </div>
            @endif

            <input type="text" name="username" class="input-field" placeholder="Username" required>
            <input type="password" name="password" class="input-field" placeholder="Password" required>
            <button type="submit" class="submit-btn">Masuk</button>
        </form>

        <!-- FORM REGISTER -->
        <form id="register-form" action="{{ url('/register') }}" method="POST" class="input-group" style="left: 100%;">
            @csrf
            
            <!-- Pesan Error Dipindah ke DALAM Form -->
            @if ($errors->any())
                <div style="color: #ff4d4d; text-align: center; margin-bottom: 15px; font-size: 13px; font-weight: 600; line-height: 1.4;">
                    {{ $errors->first() }}
                </div>
            @endif

            <input type="text" name="username" class="input-field" placeholder="Buat Username" required>
            <input type="password" name="password" class="input-field" placeholder="Buat Password" required>
            <button type="submit" class="submit-btn register-variant">Daftar & Simpan</button>
        </form>
    </div>
</main>
@endsection

@section('scripts')
<script>
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const btnActive = document.getElementById('btn-active');
    const tglLogin = document.getElementById('tgl-login');
    const tglRegister = document.getElementById('tgl-register');

    function switchForm(type) {
        if (type === 'register') {
            loginForm.style.left = '-100%';    
            registerForm.style.left = '0%';    
            btnActive.style.left = '110px';
            
            tglRegister.classList.add('btn-white-text', 'btn-dark-text');
            tglLogin.classList.remove('btn-white-text', 'btn-dark-text');
        } else {
            loginForm.style.left = '0%';       
            registerForm.style.left = '100%';  
            btnActive.style.left = '0px';
            
            tglLogin.classList.add('btn-white-text', 'btn-dark-text');
            tglRegister.classList.remove('btn-white-text', 'btn-dark-text');
        }
    }
</script>
@endsection