<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembelianController extends Controller
{
    // Menampilkan riwayat pembelian
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Pembelian::with('produk');

        // Pelanggan hanya melihat pembelian miliknya
        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $pembelians = $query
            ->when($request->filled('search'), function ($query) use ($search) {
                $query->whereHas('produk', function ($q) use ($search) {
                    $q->where('nama_produk', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->get();

        return view('pembelian.index', compact('pembelians', 'search'));
    }

    // Menampilkan form tambah khusus admin
    public function create()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $produks = Produk::where('is_aktif', true)->orderBy('nama_produk')->get();

        return view('pembelian.create', compact('produks'));
    }

    // Menyimpan data pembelian
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $this->validasi($request);

        $produk = Produk::findOrFail($request->produk_id);

        $data['total_harga'] = $produk->harga * $request->jumlah_beli;

        Pembelian::create($data);

        return redirect()->route('pembelian.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // Menampilkan form edit
    public function edit(Pembelian $pembelian)
    {
        $this->cekAkses($pembelian);

        if (Auth::user()->role !== 'admin') {
            abort_unless(
                $pembelian->status_pembayaran === 'Belum Lunas', 403
            );

            return view('pembelian.edit_pelanggan', compact('pembelian'));
        }

        $produks = Produk::where('is_aktif', true)
            ->orWhere('id', $pembelian->produk_id)
            ->orderBy('nama_produk')
            ->get();

        return view('pembelian.edit', compact('pembelian', 'produks'));
    }

    // Memperbarui data pembelian
    public function update(Request $request, Pembelian $pembelian)
    {
        $this->cekAkses($pembelian);

        // Pelanggan hanya dapat mengubah metode pembayaran
        if (Auth::user()->role !== 'admin') {

            abort_unless(
                $pembelian->status_pembayaran === 'Belum Lunas', 403
            );

            $data = $request->validate([
                'metode_pembayaran' => 'required|in:Tunai,Transfer,E-Wallet,Cicilan',
            ]);

            $pembelian->update($data);

            return redirect()->route('pembelian.index')
                ->with('success', 'Metode pembayaran berhasil diubah');
        }

        // Admin hanya dapat mengubah status pembayaran
        $data = $request->validate([
            'status_pembayaran' => 'required|in:Belum Lunas,Lunas',
        ]);

        $pembelian->update($data);

        return redirect()->route('pembelian.index')
            ->with('success', 'Status pembayaran berhasil diubah');
    }

    // Menghapus data khusus admin
    public function destroy(Pembelian $pembelian)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $pembelian->delete();

        return redirect()->route('pembelian.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // Memeriksa hak akses pembelian
    private function cekAkses(Pembelian $pembelian)
    {
        abort_unless(
            Auth::user()->role === 'admin' ||
            ($pembelian->user_id !== null &&
            (int) $pembelian->user_id === (int) Auth::id()),
            403
        );
    }

    // Validasi data admin
    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'produk_id' => 'required|exists:produks,id',
            'jumlah_beli' => 'required|integer|min:1|max:10000',
            'metode_pembayaran' => 'required|in:Tunai,Transfer,E-Wallet,Cicilan',
            'status_pembayaran' => 'required|in:Lunas,Belum Lunas',
        ]);
    }
}
