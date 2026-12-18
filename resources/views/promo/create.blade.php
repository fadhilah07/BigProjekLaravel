@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">Tambah Promo</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">

        <form action="{{ route('promo.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Produk
                </label>
                <select name="produk_id"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produks as $produk)
                        <option value="{{ $produk->id }}"
                                {{ old('produk_id', $selectedProdukId) == $produk->id ? 'selected' : '' }}>
                            {{ $produk->nama_produk }} (Rp {{ number_format($produk->harga, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Nama Promo
                </label>
                <input type="text"
                       name="nama_promo"
                       value="{{ old('nama_promo') }}"
                       placeholder="Contoh: Diskon Akhir Tahun"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">
                    Potongan Harga (%)
                </label>
                <input type="number"
                       name="potongan_harga"
                       value="{{ old('potongan_harga') }}"
                       placeholder="Contoh: 20"
                       min="1"
                       max="100"
                       class="w-full border rounded px-3 py-2"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Status
                </label>
                <select name="status"
                        class="w-full border rounded px-3 py-2"
                        required>
                    <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded">
                    Simpan Promo
                </button>

                <a href="{{ route('promo.index') }}"
                   class="bg-gray-500 text-white px-5 py-2 rounded">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>
@endsection