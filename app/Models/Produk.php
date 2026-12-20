<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'ukuran',
        'bahan',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function promoAktif()
{
    return $this->hasOne(Promo::class, 'produk_id')
                ->where('status', 'Aktif')
                ->latest();
}
}
