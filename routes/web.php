<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA LANGSUNG KATALOG
Route::get('/', [AkunController::class, 'katalog'])->name('home');

// LOGIN DAN REGISTER
Route::get('/login', [AkunController::class, 'showLogin'])->name('login');
Route::post('/login', [AkunController::class, 'login'])->name('login.proses');

Route::get('/register', [AkunController::class, 'showRegister'])->name('register');
Route::post('/register', [AkunController::class, 'register'])->name('register.proses');

Route::post('/logout', [AkunController::class, 'logout'])->name('logout');

// KATALOG BISA DIAKSES TANPA LOGIN
Route::get('/katalog', [AkunController::class, 'katalog'])
    ->name('katalog.index');

// FITUR YANG MEMERLUKAN LOGIN (USER & ADMIN)
Route::middleware('auth')->group(function () {

    // KERANJANG BELANJA
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang', [KeranjangController::class, 'store'])
        ->name('store');

    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');

    Route::put('/keranjang/{keranjang}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');

    // CHECKOUT
    Route::post('/checkout', [KeranjangController::class, 'checkout'])
        ->name('keranjang.checkout');
});

// ROUTE KHUSUS ADMIN (User biasa yang akses lewat URL akan dilempar ke /katalog)
Route::middleware(['auth', 'role:admin'])->group(function () {

    // KELOLA PRODUK
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    // KELOLA PROMO
    Route::resource('promo', PromoController::class);
});