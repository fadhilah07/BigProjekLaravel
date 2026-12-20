<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $produks = Produk::with('promoAktif')
            ->where('is_aktif', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('promo.index', compact('produks', 'search'));
    }

    public function create(Request $request)
    {
        $produks = Produk::where('is_aktif', true)
            ->orderBy('nama_produk')
            ->get();
        $selectedProdukId = $request->produk_id;

        return view('promo.create', compact('produks', 'selectedProdukId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'nama_promo' => 'required',
            'potongan_harga' => 'required|numeric|min:1|max:100',
            'status' => 'required',
        ]);

        Promo::create([
            'produk_id' => $request->produk_id,
            'kode_promo' => 'PROMO-' . strtoupper(uniqid()),
            'nama_promo' => $request->nama_promo,
            'potongan_harga' => $request->potongan_harga,
            'status' => $request->status,
        ]);

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil ditambahkan!');
    }

    public function edit(Promo $promo)
    {
        $produks = Produk::where('is_aktif', true)
            ->orderBy('nama_produk')
            ->get();
        return view('promo.edit', compact('promo', 'produks'));
    }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'nama_promo' => 'required',
            'potongan_harga' => 'required|numeric|min:1|max:100',
            'status' => 'required',
        ]);

        $promo->update([
            'produk_id' => $request->produk_id,
            'nama_promo' => $request->nama_promo,
            'potongan_harga' => $request->potongan_harga,
            'status' => $request->status,
        ]);

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil diperbarui!');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();

        return redirect()->route('promo.index')
            ->with('success', 'Promo berhasil dihapus!');
    }
}