@extends('layouts.pembelian')

@section('content')

<a href="{{ route('katalog.index') }}"
    class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg mb-4">
    Kembali
</a>

<h1 class="text-2xl font-bold mb-5">
    Data Pembelian dan Pembayaran
</h1>

@if(session('success'))
    <div class="bg-green-200 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if (auth()->user()->role === 'admin')
{{-- <a href="{{ route('pembelian.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded">
    Tambah Pembelian
</a> --}}
@endif

<form action="{{ route('pembelian.index') }}"
      method="GET" class="my-5">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Cari nama produk"
           class="border bg-white p-2 rounded">

    <button class="bg-gray-700 text-white px-4 py-2 rounded">
        Cari
    </button>

</form>

<div class="overflow-x-auto">
<table class="w-full bg-white border">

    <thead class="bg-gray-200">
        <tr>
            <th class="border p-2">No</th>
            <th class="border p-2">Pelanggan</th>
            <th class="border p-2">Produk</th>
            <th class="border p-2">Jumlah</th>
            <th class="border p-2">Total Harga</th>
            <th class="border p-2">Pembayaran</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($pembelians as $pembelian)
        <tr class="text-center">

            <td class="border p-2">
                {{ $loop->iteration }}
            </td>

            <td class="border p-2">
                {{ $pembelian->nama_pelanggan }}
            </td>

           <td class="border p-2">
                {{ $pembelian->produk?->nama_produk ?? 'Produk tidak tersedia' }}
            </td>

            <td class="border p-2">
                {{ $pembelian->jumlah_beli }}
            </td>

            <td class="border p-2">
                Rp{{ number_format($pembelian->total_harga, 0, ',', '.') }}
            </td>

            <td class="border p-2">
                {{ $pembelian->metode_pembayaran }}
            </td>

            <td class="border p-2">
                {{ $pembelian->status_pembayaran }}
            </td>

            <td class="p-3">
                <div class="flex gap-2">

                    @if (auth()->user()->role === 'admin' || $pembelian->status_pembayaran === 'Belum Lunas')
                        <a href="{{ route('pembelian.edit', $pembelian->id) }}"
                            class="bg-yellow-500 text-white px-3 py-1 rounded">
                            Edit
                        </a>
                    @endif

                    @if (auth()->user()->role === 'admin')
                        <form action="{{ route('pembelian.destroy', $pembelian->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-600 text-white px-3 py-1 rounded">
                                Hapus
                            </button>

                        </form>
                    @endif

                </div>
            </td>
        </tr>

        @empty
        <tr>
            <td colspan="8" class="text-center p-4">
                Data tidak ditemukan
            </td>
        </tr>
        @endforelse
    </tbody>

</table>
</div>

@endsection