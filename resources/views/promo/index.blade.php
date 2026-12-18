@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-100 px-4 py-8 md:px-8">

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-blue-900">
                Manajemen Promo
            </h1>
            <p class="text-gray-500 mt-2">
                Kelola potongan harga persen untuk setiap produk dengan mudah.
            </p>
        </div>

        <!-- Pesan Berhasil -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Promo -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

           <div class="p-6 border-b">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Daftar Produk & Promo
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Informasi seluruh produk beserta promo aktif yang terhubung.
                    </p>
                </div>

            </div>

            <!-- Pencarian -->
            <div class="p-6">
                <form action="{{ route('promo.index') }}" method="GET"
                      class="flex flex-col sm:flex-row gap-3">

                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama produk atau kategori..."
                           class="border border-gray-300 rounded-xl px-4 py-3 w-full focus:ring-2 focus:ring-blue-400 outline-none">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl cursor-pointer">
                        Cari
                    </button>

                    <a href="{{ route('promo.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-xl text-center">
                        Reset
                    </a>

                </form>
            </div>

            <!-- Isi Tabel -->
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-blue-50 text-blue-900">
                        <tr>
                            <th class="p-4">No</th>
                            <th class="p-4">Nama Produk</th>
                            <th class="p-4">Harga Asli</th>
                            <th class="p-4">Potongan Harga</th>
                            <th class="p-4">Harga Diskon</th>
                            <th class="p-4 text-center">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($produks as $produk)
                            @php
                                $promo = $produk->promoAktif;
                                $persen = $promo ? (float) $promo->potongan_harga : 0;
                                $hargaDiskon = $promo
                                    ? max(0, $produk->harga - ($produk->harga * $persen / 100))
                                    : $produk->harga;
                            @endphp

                            <tr class="hover:bg-slate-50">

                                <td class="p-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-4 font-medium text-gray-800">
                                    {{ $produk->nama_produk }}
                                </td>

                                <td class="p-4 text-gray-700">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </td>

                                <td class="p-4">
                                    @if($promo)
                                        <span class="bg-red-100 text-red-600 px-3 py-1 rounded-lg font-bold">
                                            {{ rtrim(rtrim(number_format($persen, 2, ',', '.'), '0'), ',') }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="p-4 font-semibold text-blue-700">
                                    Rp {{ number_format($hargaDiskon, 0, ',', '.') }}
                                </td>

                                <td class="p-4 text-center">
                                    @if($promo && $promo->status === 'Aktif')
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full font-semibold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full font-semibold">
                                            Belum Ada Promo
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    <div class="flex justify-center gap-2">
                                        @if($promo)
                                            <a href="{{ route('promo.edit', $promo->id) }}"
                                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-2 rounded-lg">
                                                Edit
                                            </a>

                                            <form action="{{ route('promo.destroy', $promo->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus promo ini?')"
                                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('promo.create', ['produk_id' => $produk->id]) }}"
                                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                                + Atur Promo
                                            </a>
                                        @endif
                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="p-10 text-center text-gray-500">
                                    Belum ada data produk.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>
@endsection