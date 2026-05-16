<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\InvoiceController;

// Halaman awal diarahkan ke Login
Route::get('/', function () {
    return redirect('/login');
});

// Route Autentikasi (Register & Login)
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', function () { return view('auth.register'); });
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout']);

// Route Khusus Admin (Akses dilindungi Middleware)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/items', [ItemController::class, 'adminIndex']);
    Route::post('/admin/items', [ItemController::class, 'store']);
    Route::put('/admin/items/{id}', [ItemController::class, 'update']);
    Route::delete('/admin/items/{id}', [ItemController::class, 'destroy']);
});

// Route Khusus User Biasa (Akses dilindungi Middleware)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/items', [ItemController::class, 'index'])->name('user.items.index');
    Route::post('/checkout/{id}', [InvoiceController::class, 'store']);
    Route::get('/invoice/{id}', [InvoiceController::class, 'show']);
});