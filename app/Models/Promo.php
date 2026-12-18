<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'produk_id',
        'kode_promo',
        'nama_promo',
        'potongan_harga',
        'status',
    ];
public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

}
