<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keranjang extends Model
{
    protected $fillable = ['user_id', 'produk_id', 'ukuran','jumlah', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Model Produk dibuat oleh Anggota 1
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function getSubtotalAttribute(): int
    {
        return (int) ($this->produk->harga * $this->jumlah);
    }
}
