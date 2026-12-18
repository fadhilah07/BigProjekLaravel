<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    // Menampilkan daftar keranjang
   public function index(Request $request)
    {
        $items = Keranjang::with('produk.promoAktif')
            ->where('user_id', auth()->id())
            ->where('status', 'aktif')
            ->when($request->q, fn ($q, $kata) => $q->whereHas('produk', fn ($p) => $p
                ->where('nama_produk', 'like', "%{$kata}%")
                ->orWhere('kategori', 'like', "%{$kata}%")))
            ->latest()
            ->get();

        $total = $items->sum(function ($item) {
            $produk = $item->produk;
            $promo = $produk->promoAktif;
            $persen = ($promo && $promo->status === 'Aktif') ? (float) $promo->potongan_harga : 0;
            $hargaSatuan = $persen > 0
                ? max(0, $produk->harga - ($produk->harga * $persen / 100))
                : $produk->harga;

            return $hargaSatuan * $item->jumlah;
        });

        return view('user.keranjang', compact('items', 'total'));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request)
    {
        $request->validate([
            'produk_id' => 'required'
        ]);

        return DB::transaction(function () use ($request) {
            $produk = Produk::whereKey($request->produk_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($produk->stok <= 0) {
                return back()->with('error', 'Stok produk habis.');
            }

            $produk->decrement('stok');

            $item = Keranjang::where('user_id', auth()->id())
                ->where('produk_id', $produk->getKey())
                ->where('status', 'aktif')
                ->first();

            if ($item) {
                $item->jumlah += 1;
                $item->save();
            } else {
                Keranjang::create([
                    'user_id'   => auth()->id(),
                    'produk_id' => $produk->getKey(),
                    'jumlah'    => 1,
                    'status'    => 'aktif',
                ]);
            }
if ($request->input('aksi') === 'beli') {
                return redirect()->route('keranjang.index');
            }

            return back();
           
        });
    }

    // Memperbarui jumlah item di keranjang
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $item = Keranjang::whereKey($id)
                ->where('user_id', auth()->id())
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->firstOrFail();

            $produk = Produk::whereKey($item->produk_id)
                ->lockForUpdate()
                ->firstOrFail();

            $jumlahBaru = (int) $request->jumlah;
            $selisih = $jumlahBaru - (int) $item->jumlah;

            if ($selisih > 0) {
                if ($produk->stok < $selisih) {
                    return back()->with('error', 'Stok produk tidak mencukupi. Sisa stok: ' . $produk->stok);
                }
                $produk->decrement('stok', $selisih);
            } elseif ($selisih < 0) {
                $produk->increment('stok', abs($selisih));
            }

            $item->jumlah = $jumlahBaru;
            $item->save();

            return back()->with('success', 'Jumlah produk berhasil diperbarui.');
        });
    }

    // Menghapus produk dari keranjang & mengembalikan stok
    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {
            $item = Keranjang::whereKey($id)
                ->where('user_id', auth()->id())
                ->where('status', 'aktif')
                ->lockForUpdate()
                ->firstOrFail();

            $produk = Produk::whereKey($item->produk_id)
                ->lockForUpdate()
                ->first();

            if ($produk) {
                $produk->increment('stok', $item->jumlah);
            }

            $item->delete();

            return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
        });
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(string $id) {}
    public function edit(string $id) {}
}