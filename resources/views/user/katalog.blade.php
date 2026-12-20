<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen flex flex-col">
    <nav
        class="bg-gradient-to-br from-[#0d47a1] to-[#1976d2] text-white px-8 py-4 flex justify-between items-center flex-wrap gap-4 shadow-[0_3px_10px_rgba(13,71,161,0.2)]">

        <h1 class="text-[20px] font-semibold tracking-wide">
            @auth
                {{ auth()->user()->role === 'admin' ? 'Admin' : 'Katalog Produk' }}
            @else
                Katalog Produk
            @endauth
        </h1>

        @auth
            <div class="flex items-center gap-2.5 flex-wrap">

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('produk.index') }}"
                        class="text-[#e3f2fd] text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-white/15 hover:bg-white/25 transition duration-200">
                        Daftar Produk
                    </a>

                    <a href="{{ route('katalog.index') }}"
                        class="text-white text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-[#0288d1] hover:bg-[#01579b] border border-blue-200/35 transition duration-200">
                        Katalog
                    </a>

                    <a href="{{ route('promo.index') }}"
                        class="text-[#e3f2fd] text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-white/15 hover:bg-white/25 transition duration-200">
                        Promo
                    </a>
                @else
                    <span class="text-sm text-blue-100 mr-1">
                        Halo,
                        <strong class="text-white">{{ auth()->user()->username }}</strong>
                    </span>
                @endif

                <a href="{{ route('pembelian.index') }}"
                    class="text-[#e3f2fd] text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-white/15 hover:bg-white/25 transition duration-200">
                    Detail Pembelian
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf

                    <button type="submit"
                        class="text-white text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-rose-600 hover:bg-rose-700 transition duration-200 cursor-pointer">
                        Logout
                    </button>
                </form>

            </div>
        @endauth

    </nav>

    <main class="max-w-6xl w-full mx-auto px-4 py-6 flex-1">

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-2.5">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-6 flex items-center gap-3">

            <form action="{{ route('katalog.index') }}" method="GET" class="flex flex-1 gap-2">

                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama produk, kategori, bahan"
                    class="w-full border border-slate-300 bg-white rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                <button type="submit"
                    class="bg-[#1976d2] hover:bg-[#0d47a1] text-white text-sm px-4 py-2 rounded-lg transition font-medium cursor-pointer">
                    Cari
                </button>

                @if ($search)
                    <a href="{{ route('katalog.index') }}"
                        class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm px-3 py-2 rounded-lg transition">
                        Reset
                    </a>
                @endif

            </form>

            @auth
                @if (auth()->user()->role !== 'admin')
                    <a href="{{ route('keranjang.index') }}"
                        class="relative flex items-center gap-2 bg-[#1976d2] hover:bg-[#0d47a1] text-white px-4 py-2 rounded-lg transition font-medium whitespace-nowrap">

                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>

                        Keranjang

                        @if (($totalKeranjang ?? 0) > 0)
                            <span
                                style="position: absolute; top: -8px; right: -8px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 9999px; background-color: #e11d48; color: #ffffff; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; border: 2px solid #ffffff; line-height: 1;">
                                {{ $totalKeranjang }}
                            </span>
                        @endif

                    </a>
                @endif
            @endauth

        </div>

        @if ($produks->isEmpty())

            <div class="bg-white rounded-xl p-8 text-center text-slate-500 text-sm shadow-sm">
                Produk tidak ditemukan.
            </div>

        @else

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

                @foreach ($produks as $produk)

                    @php
                        $gambarAda = $produk->gambar
                            && \Illuminate\Support\Facades\Storage::disk('public')->exists($produk->gambar);
                        $imgUrl = $gambarAda ? asset('storage/' . $produk->gambar) : '';
                        $hargaAsli = $produk->harga;

                        $promo = $produk->promoAktif;

                        $diskonPersen = $promo && $promo->status === 'Aktif'
                            ? (float) $promo->potongan_harga : 0;

                        $hargaDiskon = $diskonPersen > 0
                            ? max(0, $hargaAsli - $hargaAsli * ($diskonPersen / 100))
                            : $hargaAsli;

                        $hargaAsliFormat = 'Rp ' . number_format($hargaAsli, 0, ',', '.');
                        $hargaDiskonFormat = 'Rp ' . number_format($hargaDiskon, 0, ',', '.');

                        $deskripsiTeks = $produk->deskripsi ?: 'Tidak ada deskripsi produk.';
                    @endphp

                    <div role="button" tabindex="0"
                        data-nama="{{ $produk->nama_produk }}"
                        data-kategori="{{ $produk->kategori }}"
                        data-ukuran="{{ $produk->ukuran }}"
                        data-bahan="{{ $produk->bahan }}"
                        data-harga="{{ $diskonPersen > 0 ? $hargaDiskonFormat : $hargaAsliFormat }}"
                        data-harga-asli="{{ $hargaAsliFormat }}"
                        data-diskon="{{ $diskonPersen }}"
                        data-stok="{{ $produk->stok }}"
                        data-deskripsi="{{ $deskripsiTeks }}"
                        data-gambar="{{ $imgUrl }}"
                        class="produk-card cursor-pointer bg-white rounded-xl shadow-sm border border-slate-200 hover:border-blue-400 hover:shadow transition overflow-hidden flex flex-col text-left">

                        <div class="relative h-44 bg-slate-100 flex items-center justify-center overflow-hidden">

                            @if ($diskonPersen > 0)
                                <span
                                    class="absolute top-2.5 right-2.5 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-md shadow-sm z-10">
                                    -{{ $diskonPersen }}%
                                </span>
                            @endif

                            @if ($gambarAda)
                                <img src="{{ $imgUrl }}"
                                    alt="{{ $produk->nama_produk }}"
                                    class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-slate-400">
                                    Tidak ada gambar
                                </span>
                            @endif

                        </div>

                        <div class="p-4 flex-1 flex flex-col justify-between space-y-3">

                            <div>
                                <span
                                    class="inline-block text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded mb-1 font-medium">
                                    {{ $produk->kategori }}
                                </span>

                                <h2 class="font-semibold text-slate-800 text-base leading-snug">
                                    {{ $produk->nama_produk }}
                                </h2>

                                <p class="text-xs text-slate-500 mt-1">
                                    Ukuran: {{ $produk->ukuran }}
                                    &bull;
                                    Bahan: {{ $produk->bahan }}
                                </p>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">

                                <div>
                                    @if ($diskonPersen > 0)

                                        <span class="text-xs text-slate-400 line-through block leading-tight">
                                            {{ $hargaAsliFormat }}
                                        </span>

                                        <span class="font-bold text-red-600 text-sm block leading-tight">
                                            {{ $hargaDiskonFormat }}
                                        </span>

                                    @else

                                        <span class="font-bold text-slate-900 text-sm block">
                                            {{ $hargaAsliFormat }}
                                        </span>

                                    @endif

                                    <span class="text-xs text-slate-500 block mt-0.5">
                                        Stok: {{ $produk->stok }}
                                    </span>

                                </div>

                                @auth

                                    @if (auth()->user()->role !== 'admin')
                                        <form action="{{ route('keranjang.tambah') }}"
                                            method="POST"
                                            onclick="event.stopPropagation()"
                                            class="flex items-center gap-1.5">

                                            @csrf

                                            <input type="hidden" name="produk_id"
                                                value="{{ $produk->getKey() }}">

                                            <button type="submit"
                                                class="bg-[#1976d2] hover:bg-[#0d47a1] disabled:opacity-50 disabled:cursor-not-allowed text-white p-2 rounded-lg transition inline-flex items-center justify-center cursor-pointer"
                                                title="Tambah ke Keranjang"
                                                {{ $produk->stok <= 0 ? 'disabled' : '' }}>

                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="9" cy="21" r="1" />
                                                    <circle cx="20" cy="21" r="1" />
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                                </svg>

                                            </button>

                                            <button type="submit" name="aksi" value="beli"
                                                class="bg-[#0d47a1] hover:bg-[#1565c0] disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium px-3 py-2 rounded-lg transition whitespace-nowrap cursor-pointer"
                                                {{ $produk->stok <= 0 ? 'disabled' : '' }}>
                                                Beli
                                            </button>

                                        </form>
                                    @endif

                                @else

                                    <a href="{{ route('login') }}" onclick="event.stopPropagation()"
                                        class="bg-[#1976d2] hover:bg-[#0d47a1] text-white p-2.5 rounded-lg transition inline-flex items-center justify-center"
                                        title="Login terlebih dahulu untuk membeli">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="9" cy="21" r="1" />
                                            <circle cx="20" cy="21" r="1" />
                                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                                        </svg>

                                    </a>

                                @endauth

                            </div>
                        </div>
                    </div>

                @endforeach

            </div>

        @endif

    </main>

    @guest
        <footer class="border-t border-slate-200 bg-white/70 py-4 text-center text-xs text-slate-500">

            Punya akun?

            <a href="{{ route('login') }}"
                class="font-semibold text-slate-700 hover:text-blue-700 hover:underline">
                Login
            </a>

            &bull;

            <a href="{{ route('register') }}"
                class="font-semibold text-slate-700 hover:text-blue-700 hover:underline">
                Registrasi
            </a>

        </footer>
    @endguest

    <div id="detailModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4 overflow-y-auto">

        <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2 my-auto">

            <div class="relative h-64 md:h-auto min-h-[280px] bg-slate-100 flex items-center justify-center overflow-hidden">

                <span id="modalDiskonBadge"
                    class="hidden absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded-md shadow-sm z-10">
                </span>

                <img id="modalGambar" src="" alt=""
                    class="w-full h-full object-cover hidden">

                <span id="modalNoGambar" class="text-sm text-slate-400">
                    Tidak ada gambar
                </span>

            </div>

            <div class="p-6 flex flex-col justify-between space-y-4">

                <div class="space-y-3">

                    <div class="flex items-start justify-between gap-3">

                        <div>
                            <span id="modalKategori"
                                class="inline-block text-xs font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded mb-1">
                            </span>

                            <h3 id="modalNama"
                                class="text-xl font-bold text-slate-900 leading-snug">
                            </h3>
                        </div>

                        <button type="button" id="tutupModal"
                            class="text-slate-400 hover:text-slate-700 text-2xl leading-none px-1 cursor-pointer">
                            &times;
                        </button>

                    </div>

                    <div class="text-sm text-slate-600 space-y-1 bg-slate-50 p-3 rounded-xl border border-slate-100">

                        <p><strong>Ukuran:</strong> <span id="modalUkuran"></span></p>
                        <p><strong>Bahan:</strong> <span id="modalBahan"></span></p>
                        <p><strong>Stok:</strong> <span id="modalStok"></span></p>

                    </div>

                    <div class="space-y-1">

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Deskripsi
                        </p>

                        <div class="bg-slate-50/50 p-3 rounded-xl border border-slate-100">
                            <p id="modalDeskripsi"
                                class="text-sm text-slate-700 leading-relaxed whitespace-pre-line max-h-40 overflow-y-auto">
                            </p>
                        </div>

                    </div>

                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">

                    <div>

                        <span id="modalHargaAsli"
                            class="hidden text-xs text-slate-400 line-through block">
                        </span>

                        <span id="modalHarga"
                            class="text-xl font-extrabold text-red-600">
                        </span>

                    </div>

                    <button type="button" id="btnTutupBawah"
                        class="bg-[#1976d2] hover:bg-[#0d47a1] text-white text-sm px-4 py-2 rounded-lg transition font-medium cursor-pointer">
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
        const modalDiskonBadge = document.getElementById('modalDiskonBadge');
        const modalHargaAsli = document.getElementById('modalHargaAsli');
        const modalHarga = document.getElementById('modalHarga');

        document.querySelectorAll('.produk-card').forEach(card => {

            card.addEventListener('click', () => {

                document.getElementById('modalNama').textContent = card.dataset.nama;
                document.getElementById('modalKategori').textContent = card.dataset.kategori;
                document.getElementById('modalUkuran').textContent = card.dataset.ukuran;
                document.getElementById('modalBahan').textContent = card.dataset.bahan;
                document.getElementById('modalStok').textContent = card.dataset.stok + ' pcs';
                document.getElementById('modalDeskripsi').textContent = card.dataset.deskripsi;

                const diskon = parseFloat(card.dataset.diskon || '0');

                modalHarga.textContent = card.dataset.harga;

                if (diskon > 0) {

                    modalDiskonBadge.textContent = `-${diskon}%`;
                    modalDiskonBadge.classList.remove('hidden');

                    modalHargaAsli.textContent = card.dataset.hargaAsli;
                    modalHargaAsli.classList.remove('hidden');

                    modalHarga.classList.remove('text-slate-900');
                    modalHarga.classList.add('text-red-600');

                } else {

                    modalDiskonBadge.classList.add('hidden');
                    modalHargaAsli.classList.add('hidden');

                    modalHarga.classList.remove('text-red-600');
                    modalHarga.classList.add('text-slate-900');

                }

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

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>

</body>

</html>