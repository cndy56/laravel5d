<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin');

    Route::resource('kategori', CategoryController::class)
        ->except('show')->parameters(['kategori' => 'category']);
    Route::resource('supplier', SupplierController::class)->except('show');
    Route::resource('produk', ProductController::class)
        ->except(['index', 'show'])->parameters(['produk' => 'product']);

    Route::get('/stok/peringatan', [StockController::class, 'peringatan'])->name('stok.peringatan');
    Route::resource('stok', StockController::class)->only(['index', 'create', 'store']);
});

// Admin dan Kasir boleh melihat produk.
// Ditaruh setelah grup Admin supaya /produk/create tidak terbaca sebagai /produk/{product}.
Route::middleware('auth')->group(function () {
    Route::resource('produk', ProductController::class)
        ->only(['index', 'show'])->parameters(['produk' => 'product']);
});
