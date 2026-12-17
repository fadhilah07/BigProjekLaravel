<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Fashion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f8fd] min-h-screen text-[#1e293b]">
    <nav class="bg-[#1565c0] shadow-sm border-b border-[#0d47a1]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('produk.index') }}" class="text-lg font-bold text-white tracking-wide">
                Admin
            </a>

            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('produk.index') }}"
                   class="inline-block px-4 py-2 rounded-[6px] text-[14px] font-semibold bg-[#1976d2] hover:bg-[#0d47a1] text-white border border-blue-200/40 transition duration-200">
                    Daftar Produk
                </a>

                <a href="{{ route('katalog.index') }}"
                   class="inline-block px-4 py-2 rounded-[6px] text-[14px] font-semibold bg-[#0288d1] hover:bg-[#01579b] text-white border border-blue-200/40 transition duration-200">
                    Katalog
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-[6px] text-[14px] font-semibold bg-rose-600 hover:bg-rose-700 text-white transition duration-200 cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div class="bg-white rounded-[10px] p-[26px] shadow-[0_4px_15px_rgba(25,118,210,0.08)]">
            
            <div class="flex justify-between items-center flex-wrap gap-[15px] mb-[22px] pb-[14px] border-b border-[#e2e8f0]">
                <h2 class="text-[#0d47a1] text-[22px] font-bold">Daftar Produk &amp; Kategori</h2>
                <a href="{{ route('produk.create') }}" 
                   class="inline-block px-4 py-[9px] rounded-[6px] text-[14px] font-semibold bg-[#1976d2] hover:bg-[#0d47a1] text-white transition duration-200">
                    + Tambah Produk Baru
                </a>
            </div>

            @if (session('success'))
                <div class="bg-[#e3f2fd] text-[#0d47a1] px-4 py-3 rounded-[6px] mb-5 font-medium text-[15px]">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('produk.index') }}" method="GET" class="flex gap-[10px] mb-5 flex-wrap">
                <input type="text" name="search" value="{{ $search ?? '' }}" 
                       placeholder="Cari nama produk, kategori, ukuran, bahan, atau deskripsi..."
                       class="flex-1 min-w-[240px] px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
                
                <button type="submit" 
                        class="px-4 py-[9px] rounded-[6px] text-[14px] font-semibold bg-[#1976d2] hover:bg-[#0d47a1] text-white transition duration-200 cursor-pointer">
                    Cari
                </button>

                @if (!empty($search))
                    <a href="{{ route('produk.index') }}" 
                       class="inline-block px-4 py-[9px] rounded-[6px] text-[14px] font-semibold bg-[#e3f2fd] hover:bg-[#bbdefb] text-[#0d47a1] border border-[#90caf9] transition duration-200">
                        Reset
                    </a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse mt-2">
                    <thead>
                        <tr class="bg-[#1565c0] text-white text-left text-[14px]">
                            <th class="py-3 px-[14px] font-semibold rounded-tl-[6px]">No</th>
                            <th class="py-3 px-[14px] font-semibold">Gambar</th>
                            <th class="py-3 px-[14px] font-semibold">Nama Produk</th>
                            <th class="py-3 px-[14px] font-semibold">Kategori</th>
                            <th class="py-3 px-[14px] font-semibold">Ukuran</th>
                            <th class="py-3 px-[14px] font-semibold">Bahan</th>
                            <th class="py-3 px-[14px] font-semibold">Deskripsi</th>
                            <th class="py-3 px-[14px] font-semibold">Harga</th>
                            <th class="py-3 px-[14px] font-semibold">Stok</th>
                            <th class="py-3 px-[14px] font-semibold rounded-tr-[6px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[14px]">
                        @forelse ($produks as $produk)
                            <tr class="border-b border-[#e2e8f0] hover:bg-[#f4f9ff] transition duration-150">
                                <td class="py-3 px-[14px]">{{ $loop->iteration }}</td>
                                <td class="py-3 px-[14px]">
                                    @if ($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}" 
                                             alt="{{ $produk->nama_produk }}" 
                                             class="w-14 h-14 object-cover rounded-[6px] border border-[#90caf9]">
                                    @else
                                        <div class="w-14 h-14 rounded-[6px] bg-[#e3f2fd] border border-[#90caf9] flex items-center justify-center text-[11px] text-[#0d47a1] font-medium text-center px-1">
                                            No Image
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-[14px] font-bold text-[#1e293b]">{{ $produk->nama_produk }}</td>
                                <td class="py-3 px-[14px] text-[#334155]">{{ $produk->kategori }}</td>
                                <td class="py-3 px-[14px] text-[#334155]">{{ $produk->ukuran }}</td>
                                <td class="py-3 px-[14px] text-[#334155]">{{ $produk->bahan }}</td>
                                <td class="py-3 px-[14px] text-[#475569] max-w-[240px]">
                                    @if ($produk->deskripsi)
                                        <p class="line-clamp-2 leading-snug" title="{{ $produk->deskripsi }}">{{ $produk->deskripsi }}</p>
                                    @else
                                        <span class="text-[#94a3b8] italic">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-[14px] whitespace-nowrap">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-[14px] whitespace-nowrap">
                                    @if ($produk->stok > 0)
                                        <span class="text-[#0d47a1] font-semibold">{{ $produk->stok }} pcs</span>
                                    @else
                                        <span class="text-[#64748b] italic">Habis (0)</span>
                                    @endif
                                </td>
                                <td class="py-3 px-[14px]">
                                    <div class="flex gap-[6px]">
                                        <a href="{{ route('produk.edit', $produk->id) }}" 
                                           class="inline-block px-3 py-[6px] rounded-[6px] text-[13px] font-semibold bg-[#0288d1] hover:bg-[#01579b] text-white transition duration-200">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus produk {{ $produk->nama_produk }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-block px-3 py-[6px] rounded-[6px] text-[13px] font-semibold bg-[#1e3a8a] hover:bg-[#172554] text-white transition duration-200 cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-6 px-[14px] text-[#64748b] border-b border-[#e2e8f0]">
                                    Belum ada data produk yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>