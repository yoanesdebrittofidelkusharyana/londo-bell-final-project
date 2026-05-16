<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek apakah belum login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Kalau user biasa mencoba masuk ke route admin, redirect ke view barang user
        if ($user->role === 'user' && $role === 'admin') {
            return redirect('/items'); 
        }

        return $next($request);
    }
}