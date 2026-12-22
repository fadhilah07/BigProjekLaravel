<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $produks = Produk::where('is_aktif', true)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('bahan', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })->orderBy('id', 'desc')->get();
        return view('produk.index', compact('produks', 'search'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'ukuran' => 'required|string|max:50',
            'bahan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $request->only([
            'nama_produk',
            'kategori',
            'ukuran',
            'bahan',
            'deskripsi',
            'harga',
            'stok',
        ]);
        $input['is_aktif'] = true;
        $pathGambarBaru = null;
        if ($request->hasFile('gambar')) {
            
            $pathGambarBaru = $request->file('gambar')->store('produk', 'public');
            $input['gambar'] = $pathGambarBaru;
        }

       $produkLama = Produk::where('is_aktif', true)
            ->whereRaw('LOWER(nama_produk) = ?', [strtolower(trim($input['nama_produk']))])
            ->whereRaw('LOWER(kategori) = ?', [strtolower(trim($input['kategori']))])
            ->whereRaw('LOWER(ukuran) = ?', [strtolower(trim($input['ukuran']))])
            ->whereRaw('LOWER(bahan) = ?', [strtolower(trim($input['bahan']))])
            ->first();

        if ($produkLama) {
            // Hapus gambar lama dari storage jika ada gambar baru yang diupload
            if ($pathGambarBaru && $produkLama->gambar && Storage::disk('public')->exists($produkLama->gambar)) {
                Storage::disk('public')->delete($produkLama->gambar);
            }

            $stokBaru = $produkLama->stok + $input['stok'];

            $produkLama->update([
                'stok' => $stokBaru,
                'harga' => $input['harga'],
                'deskripsi' => $input['deskripsi'] ?? $produkLama->deskripsi,
                'gambar' => $pathGambarBaru ?? $produkLama->gambar,
            ]);

            return redirect()->route('produk.index')
                ->with('success', 'Produk sama maka stok bertambah menjadi '.$stokBaru.' pcs.');
        }

        Produk::create($input);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
       $produk = Produk::where('is_aktif', true)->findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
       $produk = Produk::where('is_aktif', true)->findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'ukuran' => 'required|string|max:50',
            'bahan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $request->only([
            'nama_produk',
            'kategori',
            'ukuran',
            'bahan',
            'deskripsi',
            'harga',
            'stok',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $input['gambar'] = $request->file('gambar')->store('produk', 'public');
        } elseif ($request->input('hapus_gambar') == '1') {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $input['gambar'] = null;
        }

        $produk->update($input);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

   public function destroy($id)
{
    $produk = Produk::where('is_aktif', true)->findOrFail($id);

    $adaBelumLunas = Pembelian::where('produk_id', $produk->id)
        ->whereRaw('LOWER(status_pembayaran) != ?', ['lunas'])
        ->exists();

    if ($adaBelumLunas) {
        return redirect()->route('produk.index')
            ->with('error', 'Produk tidak bisa dihapus karena masih ada transaksi yang belum lunas.');
    }

    $produk->update(['is_aktif' => false]);

    return redirect()->route('produk.index')
        ->with('success', 'Produk berhasil dihapus dari katalog.');
}
}