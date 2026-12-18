{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen">
    <main class="max-w-6xl mx-auto px-4 py-10">

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('katalog.index') }}"
                    class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3 py-1.5 rounded-md transition">
                    &larr; Kembali
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Keranjang belanja</h1>
            </div>

            <form action="{{ route('keranjang.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari item di keranjang"
                    class="w-full sm:w-64 border border-slate-300 bg-white rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                    class="bg-neutral-800 hover:bg-neutral-900 text-white text-sm font-medium px-4 py-2 rounded-md transition cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-2.5">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-lg overflow-x-auto shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#f7f7f4] border-b border-slate-200 text-slate-800 font-semibold">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $produk = $item->produk;
                            $promo = $produk?->promoAktif;
                            $persen = ($promo && $promo->status === 'Aktif') ? (float) $promo->potongan_harga : 0;
                            $hargaAsli = $produk->harga ?? 0;
                            $hargaSatuan = $persen > 0
                                ? max(0, $hargaAsli - ($hargaAsli * $persen / 100))
                                : $hargaAsli;
                            $subtotalItem = $hargaSatuan * $item->jumlah;
                        @endphp
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3.5 text-slate-800">
                                {{ $produk->nama_produk ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">
                                {{ $produk->kategori ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('keranjang.update', $item->getKey()) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1"
                                        class="w-16 border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="submit"
                                        class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium px-3 py-1.5 rounded transition cursor-pointer">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button"
                                    data-url="{{ route('keranjang.destroy', $item->getKey()) }}"
                                    data-nama="{{ $produk->nama_produk ?? 'ini' }}"
                                    class="btn-hapus bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded transition cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500 bg-white">
                                Tidak ada produk di keranjang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-[#f7f7f4] border-t border-slate-200">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-right font-bold text-slate-900">
                            Total
                        </td>
                        <td class="px-4 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($items->isEmpty() ? 0 : $total, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($items->isNotEmpty())
            <div class="mt-5 flex justify-end">
                <form action="{{ route('keranjang.checkout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-[#1565c0] hover:bg-[#0d47a1] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition cursor-pointer">
                        Beli sekarang
                    </button>
                </form>
            </div>
        @endif

    </main>

    
    <div id="modalHapus"
        style="display: none; position: fixed; inset: 0; z-index: 50; background-color: rgba(0, 0, 0, 0.55); align-items: center; justify-content: center; padding: 16px;">
        <div
            style="background-color: #ffffff; border-radius: 14px; width: 100%; max-width: 420px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.1);">
            <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0;">
                Hapus produk?
            </h2>
            <p style="font-size: 14px; color: #475569; margin: 0 0 20px 0; line-height: 1.5;">
                Yakin hapus produk <strong id="namaProdukHapus" style="color: #0f172a;"></strong> di keranjang?
            </p>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" id="btnBatalHapus"
                    style="background-color: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 500; cursor: pointer;">
                    Batal
                </button>

                <form id="formHapusKeranjang" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="background-color: #dc2626; color: #ffffff; border: none; border-radius: 8px; padding: 9px 16px; font-size: 14px; font-weight: 500; cursor: pointer;">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const modalHapus = document.getElementById('modalHapus');
        const formHapus = document.getElementById('formHapusKeranjang');
        const namaProdukHapus = document.getElementById('namaProdukHapus');

        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', () => {
                formHapus.action = btn.dataset.url;
                namaProdukHapus.textContent = btn.dataset.nama;
                modalHapus.style.display = 'flex';
            });
        });

        function tutupModalHapus() {
            modalHapus.style.display = 'none';
        }

        document.getElementById('btnBatalHapus').addEventListener('click', tutupModalHapus);
        modalHapus.addEventListener('click', (e) => {
            if (e.target === modalHapus) tutupModalHapus();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalHapus.style.display === 'flex') {
                tutupModalHapus();
            }
        });
    </script>
</body>

</html> --}}

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen">
    <main class="max-w-6xl mx-auto px-4 py-10">

        <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('katalog.index') }}"
                    class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium px-3 py-1.5 rounded-md transition">
                    &larr; Kembali
                </a>
                <h1 class="text-2xl font-bold text-slate-900">Keranjang belanja</h1>
            </div>

            <form action="{{ route('keranjang.index') }}" method="GET" class="flex items-center gap-2">
                <input type="text" name="q" value="{{ request('q') }}"
                    placeholder="Cari item di keranjang"
                    class="w-full sm:w-64 border border-slate-300 bg-white rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                    class="bg-neutral-800 hover:bg-neutral-900 text-white text-sm font-medium px-4 py-2 rounded-md transition cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-2.5">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-lg overflow-x-auto shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#f7f7f4] border-b border-slate-200 text-slate-800 font-semibold">
                    <tr>
                        <th class="px-4 py-3 w-10 text-center">
                            <input type="checkbox" id="checkAll" checked
                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                        </th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $produk = $item->produk;
                            $promo = $produk?->promoAktif;
                            $persen = ($promo && $promo->status === 'Aktif') ? (float) $promo->potongan_harga : 0;
                            $hargaAsli = $produk->harga ?? 0;
                            $hargaSatuan = $persen > 0
                                ? max(0, $hargaAsli - ($hargaAsli * $persen / 100))
                                : $hargaAsli;
                            $subtotalItem = $hargaSatuan * $item->jumlah;
                        @endphp
                        <tr class="border-b border-slate-100">
                            <td class="px-4 py-3.5 text-center">
                                <input type="checkbox"
                                    form="formCheckout"
                                    name="keranjang_ids[]"
                                    value="{{ $item->getKey() }}"
                                    data-subtotal="{{ $subtotalItem }}"
                                    checked
                                    class="item-checkbox w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                            </td>
                            <td class="px-4 py-3.5 text-slate-800">
                                {{ $produk->nama_produk ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">
                                {{ $produk->kategori ?? '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <form action="{{ route('keranjang.update', $item->getKey()) }}" method="POST"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1"
                                        class="w-16 border border-slate-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="submit"
                                        class="border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium px-3 py-1.5 rounded transition cursor-pointer">
                                        Ubah
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($subtotalItem, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                <button type="button"
                                    data-url="{{ route('keranjang.destroy', $item->getKey()) }}"
                                    data-nama="{{ $produk->nama_produk ?? 'ini' }}"
                                    class="btn-hapus bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded transition cursor-pointer">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500 bg-white">
                                Tidak ada produk di keranjang
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-[#f7f7f4] border-t border-slate-200">
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-right font-bold text-slate-900">
                            Total
                        </td>
                        <td id="totalHarga" class="px-4 py-3 text-right font-bold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($items->isEmpty() ? 0 : $total, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($items->isNotEmpty())
            <div class="mt-5 flex justify-end">
                <form id="formCheckout" action="{{ route('keranjang.checkout') }}" method="POST">
                    @csrf
                    <button type="submit" id="btnBeliSekarang"
                        class="bg-[#1565c0] hover:bg-[#0d47a1] disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition cursor-pointer">
                        Beli sekarang
                    </button>
                </form>
            </div>
        @endif

    </main>

    {{-- Pop-up Konfirmasi Hapus --}}
    <div id="modalHapus"
        style="display: none; position: fixed; inset: 0; z-index: 50; background-color: rgba(0, 0, 0, 0.55); align-items: center; justify-content: center; padding: 16px;">
        <div
            style="background-color: #ffffff; border-radius: 14px; width: 100%; max-width: 420px; padding: 24px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.1);">
            <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 8px 0;">
                Hapus produk?
            </h2>
            <p style="font-size: 14px; color: #475569; margin: 0 0 20px 0; line-height: 1.5;">
                Yakin hapus produk <strong id="namaProdukHapus" style="color: #0f172a;"></strong> di keranjang?
            </p>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" id="btnBatalHapus"
                    style="background-color: #ffffff; color: #0f172a; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 16px; font-size: 14px; font-weight: 500; cursor: pointer;">
                    Batal
                </button>

                <form id="formHapusKeranjang" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="background-color: #dc2626; color: #ffffff; border: none; border-radius: 8px; padding: 9px 16px; font-size: 14px; font-weight: 500; cursor: pointer;">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // --- Script Modal Hapus ---
        const modalHapus = document.getElementById('modalHapus');
        const formHapus = document.getElementById('formHapusKeranjang');
        const namaProdukHapus = document.getElementById('namaProdukHapus');

        document.querySelectorAll('.btn-hapus').forEach(btn => {
            btn.addEventListener('click', () => {
                formHapus.action = btn.dataset.url;
                namaProdukHapus.textContent = btn.dataset.nama;
                modalHapus.style.display = 'flex';
            });
        });

        function tutupModalHapus() {
            modalHapus.style.display = 'none';
        }

        document.getElementById('btnBatalHapus').addEventListener('click', tutupModalHapus);
        modalHapus.addEventListener('click', (e) => {
            if (e.target === modalHapus) tutupModalHapus();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalHapus.style.display === 'flex') {
                tutupModalHapus();
            }
        });

        // --- Script Pilih Produk & Hitung Total Otomatis ---
        const checkAll = document.getElementById('checkAll');
        const itemCheckboxes = document.querySelectorAll('.item-checkbox');
        const totalHargaEl = document.getElementById('totalHarga');
        const btnBeliSekarang = document.getElementById('btnBeliSekarang');

        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function hitungTotalTerpilih() {
            let total = 0;
            let jumlahTercentang = 0;

            itemCheckboxes.forEach(cb => {
                if (cb.checked) {
                    total += parseFloat(cb.dataset.subtotal || '0');
                    jumlahTercentang++;
                }
            });

            if (totalHargaEl) {
                totalHargaEl.textContent = formatRupiah(total);
            }

            if (checkAll && itemCheckboxes.length > 0) {
                checkAll.checked = jumlahTercentang === itemCheckboxes.length;
            }

            if (btnBeliSekarang) {
                btnBeliSekarang.disabled = jumlahTercentang === 0;
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', () => {
                itemCheckboxes.forEach(cb => cb.checked = checkAll.checked);
                hitungTotalTerpilih();
            });
        }

        itemCheckboxes.forEach(cb => {
            cb.addEventListener('change', hitungTotalTerpilih);
        });

        hitungTotalTerpilih();
    </script>
</body>

</html>