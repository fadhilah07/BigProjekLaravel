<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AkunController::class, 'katalog'])->name('home');

Route::get('/login', [AkunController::class, 'showLogin'])->name('login');
Route::post('/login', [AkunController::class, 'login'])->name('login.proses');

Route::get('/register', [AkunController::class, 'showRegister'])->name('register');
Route::post('/register', [AkunController::class, 'register'])->name('register.proses');

Route::post('/logout', [AkunController::class, 'logout'])->name('logout');


Route::get('/katalog', [AkunController::class, 'katalog'])
    ->name('katalog.index');

Route::middleware('auth')->group(function () {

   
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('keranjang.index');

    Route::post('/keranjang/tambah', [KeranjangController::class, 'tambah'])
        ->name('keranjang.tambah');

    Route::put('/keranjang/{keranjang}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');

    Route::get('/checkout', [KeranjangController::class, 'showCheckout'])
        ->name('keranjang.checkout.form');

    Route::post('/checkout', [KeranjangController::class, 'checkout'])
        ->name('keranjang.checkout');


    Route::resource('pembelian', PembelianController::class)
        ->except(['show']);
});


Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    Route::resource('promo', PromoController::class);
});
