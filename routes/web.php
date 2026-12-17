<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AkunController::class, 'showLogin'])->name('login');
Route::get('/login', [AkunController::class, 'showLogin']);
Route::post('/login', [AkunController::class, 'login'])->name('login.proses');
Route::get('/register', [AkunController::class, 'showRegister'])->name('register');
Route::post('/register', [AkunController::class, 'register'])->name('register.proses');
Route::post('/logout', [AkunController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/katalog', [AkunController::class, 'katalog'])->name('katalog.index');

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});