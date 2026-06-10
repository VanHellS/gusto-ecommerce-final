<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login/register
    public function showLogin()
    {
        return view('login');
    }

    // Proses Registrasi
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|min:3'
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password) // Enkripsi password
        ]);

        Auth::login($user); // Langsung login setelah daftar

        return redirect('/')->with('success', 'Akun berhasil didaftarkan!');
    }

    // Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Login Berhasil!');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ]);
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}