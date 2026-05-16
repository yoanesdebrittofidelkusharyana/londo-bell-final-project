<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Fungsi untuk memproses Registrasi
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:40', // Minimal 3 huruf, Maksimal 40 huruf
            'email' => ['required', 'string', 'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', 'unique:users'], // Harus mempunyai @gmail.com
            'password' => 'required|string|min:6|max:12', // Minimal 6 huruf, maksimal 12 huruf
            'phone' => ['required', 'string', 'regex:/^08[0-9]+$/'] // Harus diawali dengan 08
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'user' // Otomatis menjadi user biasa
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login!');
    }

    // Fungsi untuk memproses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Cek role untuk menentukan arah redirect
            if (Auth::user()->role === 'admin') {
                return redirect('/admin/items'); // Admin diarahkan ke halaman CRUD
            }
            
            return redirect('/items'); // User diarahkan ke halaman katalog barang
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // Fungsi untuk Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}