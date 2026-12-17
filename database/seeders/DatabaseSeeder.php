<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin permanen bawaan sistem
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        // Data produk awal
        // Produk::firstOrCreate(
        //     ['nama_produk' => 'Kemeja Linen Oversize Biru'],
        //     [
        //         'kategori'  => 'Atasan',
        //         'ukuran'    => 'L',
        //         'bahan'     => 'Katun Linen',
        //         'deskripsi' => 'Kemeja berbahan katun linen yang adem dan jatuh, cocok untuk gaya kasual maupun semi-formal.',
        //         'harga'     => 185000,
        //         'stok'      => 15,
        //         'gambar'    => null,
        //     ]
        // );

        // Produk::firstOrCreate(
        //     ['nama_produk' => 'Celana Kulot Highwaist Denim'],
        //     [
        //         'kategori'  => 'Bawahan',
        //         'ukuran'    => 'M',
        //         'bahan'     => 'Denim',
        //         'deskripsi' => 'Celana kulot potongan highwaist dengan bahan denim tebal yang nyaman dipakai seharian.',
        //         'harga'     => 230000,
        //         'stok'      => 8,
        //         'gambar'    => null,
        //     ]
        // );
    }
}