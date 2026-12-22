@if($errors->any())
    <div class="bg-red-200 p-3 mb-4 rounded">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<!-- Nama Pelanggan -->
<div class="mb-4">

    <label>Nama Pelanggan</label>

    <input type="text"
           name="nama_pelanggan"
           value="{{ old('nama_pelanggan', $pembelian->nama_pelanggan ?? '') }}"
           class="w-full border rounded p-2"
           required disabled>

</div>

<!-- Produk -->
<div class="mb-4">

    <label>Produk</label>

    <select name="produk_id" class="w-full border rounded p-2" required>

        <option value="">Pilih Produk</option>

        @foreach($produks as $produk)

            <option value="{{ $produk->id }}"
                @selected(old('produk_id', $pembelian->produk_id ?? '') == $produk->id) disabled>

                {{ $produk->nama_produk }} -
                Rp{{ number_format($produk->harga, 0, ',', '.') }}

            </option>

        @endforeach

    </select>

</div>

<!-- Jumlah Beli -->
<div class="mb-4">

    <label>Jumlah Beli</label>

    <input type="number"
           name="jumlah_beli"
           min="1"
           value="{{ old('jumlah_beli', $pembelian->jumlah_beli ?? 1) }}"
           class="w-full border rounded p-2"
           required disabled>

</div>

<!-- Metode Pembayaran -->
<div class="mb-4">

    <label>Metode Pembayaran</label>

    <select name="metode_pembayaran" class="w-full border rounded p-2">

        @foreach(['Tunai', 'Transfer', 'E-Wallet', 'Cicilan'] as $metode)

            <option value="{{ $metode }}"
                @selected(old('metode_pembayaran', $pembelian->metode_pembayaran ?? 'Tunai') == $metode) disabled>

                {{ $metode }}

            </option>

        @endforeach

    </select>

</div>

<!-- Status Pembayaran -->
<div class="mb-4">

    <label>Status Pembayaran</label>

    <select name="status_pembayaran" class="w-full border rounded p-2")>

        @foreach(['Belum Lunas', 'Lunas'] as $status)

            <option value="{{ $status }}"
                @selected(old('status_pembayaran', $pembelian->status_pembayaran ?? 'Belum Lunas') == $status) >

                {{ $status }}

            </option>

        @endforeach

    </select>

</div>

<button type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded">
    Simpan
</button>

<a href="{{ route('pembelian.index') }}"
   class="bg-gray-500 text-white px-4 py-2 rounded">
    Kembali
</a>