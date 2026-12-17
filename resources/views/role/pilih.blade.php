@extends('layouts.app')

@section('title', 'Pilih Role - BlueStyle Fashion')

@section('content')
<div style="text-align: center; margin-top: 30px;">
    <h1 style="color: #1e3a8a; margin-bottom: 8px;">Selamat Datang di BlueStyle Fashion</h1>
    <p style="color: #475569; margin-bottom: 32px;">Pilih peran (role) untuk masuk ke sistem e-commerce fashion</p>

    @if(session('error_role'))
        <div class="alert-success" style="max-width: 500px; margin: 0 auto 20px; background: #fee2e2; border-color: #dc2626; color: #991b1b;">
            {{ session('error_role') }}
        </div>
    @endif

    <div style="display: flex; gap: 24px; justify-content: center; flex-wrap: wrap;">
        <div class="card" style="width: 320px; text-align: center; border-top: 5px solid #1e3a8a;">
            <h2 style="color: #1e3a8a; margin-top: 0;">Role Admin</h2>
            <p style="font-size: 14px; color: #475569; min-height: 44px;">
                Mengelola data produk fashion & kategori (Tambah, Cari, Edit, dan Hapus).
            </p>
            <a href="{{ route('role.pilih.aksi', 'admin') }}" class="btn btn-primary" style="width: 100%; margin-top: 12px;">
                Masuk sebagai Admin
            </a>
        </div>

        <div class="card" style="width: 320px; text-align: center; border-top: 5px solid #0284c7;">
            <h2 style="color: #0284c7; margin-top: 0;">Role User</h2>
            <p style="font-size: 14px; color: #475569; min-height: 44px;">
                Melihat katalog produk fashion dan mencari berdasarkan nama produk atau kategori.
            </p>
            <a href="{{ route('role.pilih.aksi', 'user') }}" class="btn btn-warning" style="width: 100%; margin-top: 12px;">
                Masuk sebagai User
            </a>
        </div>
    </div>
</div>
@endsection