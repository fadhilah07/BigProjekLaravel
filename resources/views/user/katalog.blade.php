<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-[#1565c0] shadow-sm border-b border-[#0d47a1]">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <h1 class="text-lg font-bold text-white">Katalog Produk</h1>

            <div class="flex items-center gap-3">
                <span class="text-sm text-blue-100">
                    Halo, <strong class="text-white">{{ auth()->user()->username }}</strong>
                </span>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('produk.index') }}"
                        class="bg-[#1976d2] hover:bg-[#0d47a1] text-white border border-blue-300/40 text-sm px-3 py-1.5 rounded-lg transition font-medium">
                        Daftar Produk
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-rose-600 hover:bg-rose-700 text-white text-sm px-3 py-1.5 rounded-lg transition font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        <form action="{{ route('katalog.index') }}" method="GET" class="mb-6 flex gap-2">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari nama produk, kategori, ukuran, atau bahan..."
                class="w-full sm:w-96 border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit"
                class="bg-[#1976d2] hover:bg-[#0d47a1] text-white text-sm px-4 py-2 rounded-lg transition font-medium">
                Cari
            </button>
            @if ($search)
                <a href="{{ route('katalog.index') }}"
                    class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm px-3 py-2 rounded-lg transition">
                    Reset
                </a>
            @endif
        </form>

        @if ($produks->isEmpty())
            <div class="bg-white rounded-xl p-8 text-center text-slate-500 text-sm shadow-sm">
                Produk tidak ditemukan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($produks as $produk)
                    @php
                        $imgUrl = $produk->gambar ? asset('storage/' . $produk->gambar) : '';
                        $hargaFormat = 'Rp ' . number_format($produk->harga, 0, ',', '.');
                        $deskripsiTeks = $produk->deskripsi ?: 'Tidak ada deskripsi produk.';
                    @endphp
                    <div role="button" tabindex="0"
                        data-nama="{{ $produk->nama_produk }}"
                        data-kategori="{{ $produk->kategori }}"
                        data-ukuran="{{ $produk->ukuran }}"
                        data-bahan="{{ $produk->bahan }}"
                        data-harga="{{ $hargaFormat }}"
                        data-stok="{{ $produk->stok }}"
                        data-deskripsi="{{ $deskripsiTeks }}"
                        data-gambar="{{ $imgUrl }}"
                        class="produk-card cursor-pointer bg-white rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow transition overflow-hidden flex flex-col text-left">

                        <div class="h-44 bg-slate-100 flex items-center justify-center overflow-hidden">
                            @if ($produk->gambar)
                                <img src="{{ $imgUrl }}" alt="{{ $produk->nama_produk }}"
                                    class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-slate-400">Tidak ada gambar</span>
                            @endif
                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                            <div>
                                <span class="inline-block text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded mb-1 font-medium">
                                    {{ $produk->kategori }}
                                </span>
                                <h2 class="font-semibold text-slate-800 text-base leading-snug">
                                    {{ $produk->nama_produk }}
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Ukuran: {{ $produk->ukuran }} &bull; Bahan: {{ $produk->bahan }}
                                </p>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="font-bold text-slate-900 text-sm">
                                    {{ $hargaFormat }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    Stok: {{ $produk->stok }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>


    <div id="detailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2 my-auto">
            <div class="h-64 md:h-auto min-h-[280px] bg-slate-100 flex items-center justify-center overflow-hidden">
                <img id="modalGambar" src="" alt="" class="w-full h-full object-cover hidden">
                <span id="modalNoGambar" class="text-sm text-slate-400">Tidak ada gambar</span>
            </div>

            <div class="p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span id="modalKategori" class="inline-block text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded mb-1"></span>
                            <h3 id="modalNama" class="text-xl font-bold text-slate-900 leading-snug"></h3>
                        </div>
                        <button type="button" id="tutupModal"
                            class="text-slate-400 hover:text-slate-700 text-2xl leading-none px-1">&times;</button>
                    </div>

                    <div class="text-sm text-slate-600 space-y-1 bg-slate-50 p-3 rounded-xl border border-slate-100">
                        <p><strong>Ukuran:</strong> <span id="modalUkuran"></span></p>
                        <p><strong>Bahan:</strong> <span id="modalBahan"></span></p>
                        <p><strong>Stok:</strong> <span id="modalStok"></span></p>
                    </div>

                    <div class="space-y-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Deskripsi</p>
                        <div class="bg-slate-50/50 p-3 rounded-xl border border-slate-100">
                            <p id="modalDeskripsi" class="text-sm text-slate-700 leading-relaxed whitespace-pre-line max-h-40 overflow-y-auto"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                    <span id="modalHarga" class="text-xl font-extrabold text-slate-900"></span>
                    <button type="button" id="btnTutupBawah"
                        class="bg-[#1976d2] hover:bg-[#0d47a1] text-white text-sm px-4 py-2 rounded-lg transition font-medium">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('detailModal');
        const modalGambar = document.getElementById('modalGambar');
        const modalNoGambar = document.getElementById('modalNoGambar');

        document.querySelectorAll('.produk-card').forEach(card => {
            card.addEventListener('click', () => {
                document.getElementById('modalNama').textContent = card.dataset.nama;
                document.getElementById('modalKategori').textContent = card.dataset.kategori;
                document.getElementById('modalUkuran').textContent = card.dataset.ukuran;
                document.getElementById('modalBahan').textContent = card.dataset.bahan;
                document.getElementById('modalHarga').textContent = card.dataset.harga;
                document.getElementById('modalStok').textContent = card.dataset.stok + ' pcs';
                document.getElementById('modalDeskripsi').textContent = card.dataset.deskripsi;

                if (card.dataset.gambar) {
                    modalGambar.src = card.dataset.gambar;
                    modalGambar.alt = card.dataset.nama;
                    modalGambar.classList.remove('hidden');
                    modalNoGambar.classList.add('hidden');
                } else {
                    modalGambar.src = '';
                    modalGambar.classList.add('hidden');
                    modalNoGambar.classList.remove('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        function tutupModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('tutupModal').addEventListener('click', tutupModal);
        document.getElementById('btnTutupBawah').addEventListener('click', tutupModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) tutupModal();
        });
    </script>
</body>
</html>