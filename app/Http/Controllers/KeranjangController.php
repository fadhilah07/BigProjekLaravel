<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangController extends Controller
{
    private function hargaSatuan(Keranjang $item): float
    {
        $produk = $item->produk;
        $promo = $produk?->promoAktif;

        $persen = ($promo && $promo->status === 'Aktif')
            ? (float) $promo->potongan_harga : 0;

        $harga = (float) ($produk?->harga ?? 0);

        return $persen > 0
            ? max(0, $harga - ($harga * $persen / 100))
            : $harga;
    }

    private function subtotal(Keranjang $item): float
    {
        return round($this->hargaSatuan($item) * $item->jumlah, 2);
    }

    
    public function index(Request $request)
    {
        $items = Keranjang::with('produk.promoAktif')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->when($request->q, fn ($q, $kata) => $q->whereHas('produk', fn ($p) => $p
                ->where(fn ($filter) => $filter
                    ->where('nama_produk', 'like', "%{$kata}%")
                    ->orWhere('kategori', 'like', "%{$kata}%"))))
            ->latest()
            ->get();

        $hargaSatuanItems = $items->mapWithKeys(fn ($item) => [
            $item->getKey() => $this->hargaSatuan($item),
        ]);

        $subtotals = $items->mapWithKeys(fn ($item) => [
            $item->getKey() => $this->subtotal($item),
        ]);

        $total = $subtotals->sum();

        return view('user.keranjang', compact(
            'items', 'total', 'hargaSatuanItems', 'subtotals'
        ));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
        ]);

        return DB::transaction(function () use ($request) {

            $produk = Produk::whereKey($request->produk_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $produk->is_aktif) {
                return back()->with('error', 'Produk sudah tidak tersedia.');
            }

            if ($produk->stok <= 0) {
                return back()->with('error', 'Stok produk habis.');
            }

            $produk->decrement('stok');

            $item = Keranjang::where('user_id', Auth::id())
                ->where('produk_id', $produk->getKey())
                ->where('status', 'aktif')
                ->first();

            if ($item) {
                $item->jumlah += 1;
                $item->save();
            } else {
                $item = Keranjang::create([
                    'user_id' => Auth::id(),
                    'produk_id' => $produk->getKey(),
                    'jumlah' => 1,
                    'status' => 'aktif',
                ]);
            }

            // Tombol beli langsung menuju checkout
            if ($request->input('aksi') === 'beli') {
                return redirect()->route('keranjang.checkout.form', [
                    'item' => $item->getKey(),
                ]);
            }

            return back();

        }, 3);
    }

    // Menampilkan halaman checkout
    public function showCheckout(Request $request)
    {
        $data = $request->validate([
            'item' => 'nullable|integer|min:1',
            'keranjang_ids' => 'nullable|array|min:1',
            'keranjang_ids.*' => 'required|integer|min:1|distinct',
        ]);

        $ids = $data['keranjang_ids'] ??
            (isset($data['item']) ? [$data['item']] : []);

        if (empty($ids)) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Pilih produk yang ingin dibeli.');
        }

        $items = Keranjang::with('produk.promoAktif')
            ->where('user_id', Auth::id())
            ->where('status', 'aktif')
            ->whereKey($ids)
            ->get();

        if ($items->count() !== count($ids) ||
            $items->contains(fn ($item) => ! $item->produk || ! $item->produk->is_aktif)) {

            return redirect()->route('keranjang.index')
                ->with('error', 'Produk yang dipilih tidak tersedia.');
        }
        $subtotals = $items->mapWithKeys(fn ($item) => [
            $item->getKey() => $this->subtotal($item),
        ]);

        $total = $subtotals->sum();

        return view('user.checkout', compact(
            'items', 'total', 'subtotals'
        ));
    }

    // Menyimpan pembelian
    public function checkout(Request $request)
    {
        $data = $request->validate([
            'metode_pembayaran' => 'required|in:Tunai,Transfer,E-Wallet,Cicilan',
            'keranjang_ids' => 'required|array|min:1',
            'keranjang_ids.*' => 'required|integer|min:1|distinct',
        ]);

        return DB::transaction(function () use ($data) {

            $items = Keranjang::with('produk.promoAktif')
                ->where('user_id', Auth::id())
                ->where('status', 'aktif')
                ->whereKey($data['keranjang_ids'])
                ->lockForUpdate()
                ->get();

           if ($items->count() !== count($data['keranjang_ids']) ||
                $items->contains(fn ($item) => ! $item->produk || ! $item->produk->is_aktif)) {

                return redirect()->route('keranjang.index')
                    ->with('error', 'Produk yang dipilih tidak tersedia.');
            }

            $total = 0;

            foreach ($items as $item) {

                $subtotal = $this->subtotal($item);

                Pembelian::create([
                    'user_id' => Auth::id(),
                    'nama_pelanggan' => Auth::user()->username,
                    'produk_id' => $item->produk_id,
                    'jumlah_beli' => $item->jumlah,
                    'total_harga' => $subtotal,
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'status_pembayaran' => 'Belum Lunas',
                ]);

                $total += $subtotal;

                // Stok sudah dikurangi saat masuk keranjang
                $item->delete();
            }

            return redirect()->route('keranjang.index')
                ->with('success', 'Pembelian berhasil disimpan. Total pembayaran: Rp '
                    .number_format($total, 0, ',', '.'));

        }, 3);
    }

    // Memperbarui jumlah item
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request, $id) {

            $item = Keranjang::whereKey($id)
                ->where('user_id', Auth::id())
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
                    return back()->with('error',
                        'Stok produk tidak mencukupi. Sisa stok: '.$produk->stok);
                }

                $produk->decrement('stok', $selisih);

            } elseif ($selisih < 0) {

                $produk->increment('stok', abs($selisih));
            }

            $item->jumlah = $jumlahBaru;
            $item->save();

            return back()->with('success', 'Jumlah produk berhasil diperbarui.');

        }, 3);
    }

    // Menghapus produk dari keranjang dan mengembalikan stok
    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {

            $item = Keranjang::whereKey($id)
                ->where('user_id', Auth::id())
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

        }, 3);
    }

    public function create() {}

    public function store(Request $request) {}

    public function show(string $id) {}

    public function edit(string $id) {}
}
