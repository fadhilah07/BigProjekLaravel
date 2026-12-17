@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="bg-white rounded-[10px] p-[26px] shadow-[0_4px_15px_rgba(25,118,210,0.08)]">
    
    <div class="flex justify-between items-center flex-wrap gap-[15px] mb-[22px] pb-[14px] border-b border-[#e2e8f0]">
        <h2 class="text-[#0d47a1] text-[22px] font-bold">Edit Detail Produk</h2>
        <a href="{{ route('produk.index') }}" 
           class="inline-block px-4 py-[9px] rounded-[6px] text-[14px] font-semibold bg-[#e3f2fd] hover:bg-[#bbdefb] text-[#0d47a1] border border-[#90caf9] transition duration-200">
            Kembali
        </a>
    </div>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" id="hapus_gambar" name="hapus_gambar" value="0">

        <div class="mb-[18px]">
            <label for="nama_produk" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Nama Produk</label>
            <input type="text" id="nama_produk" name="nama_produk" 
                   value="{{ old('nama_produk', $produk->nama_produk) }}"
                   class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
            @error('nama_produk')
                <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-[18px]">
            <label for="kategori" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Kategori Fashion</label>
            <input type="text" id="kategori" name="kategori" list="daftar-kategori"
                   value="{{ old('kategori', $produk->kategori) }}"
                   class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
            <datalist id="daftar-kategori">
                <option value="Atasan">
                <option value="Bawahan">
                <option value="Outerwear / Jaket">
                <option value="Sepatu">
                <option value="Aksesoris">
            </datalist>
            @error('kategori')
                <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-[18px]">
            <div>
                <label for="ukuran" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Ukuran</label>
                <input type="text" id="ukuran" name="ukuran" list="daftar-ukuran"
                       value="{{ old('ukuran', $produk->ukuran) }}"
                       class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
                <datalist id="daftar-ukuran">
                    <option value="S">
                    <option value="M">
                    <option value="L">
                    <option value="XL">
                    <option value="XXL">
                    <option value="All Size">
                </datalist>
                @error('ukuran')
                    <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="bahan" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Bahan</label>
                <input type="text" id="bahan" name="bahan" list="daftar-bahan"
                       value="{{ old('bahan', $produk->bahan) }}"
                       class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
                <datalist id="daftar-bahan">
                    <option value="Katun Combed 30s">
                    <option value="Katun Linen">
                    <option value="Denim">
                    <option value="Fleece">
                    <option value="Polyester">
                </datalist>
                @error('bahan')
                    <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-[18px]">
            <label for="deskripsi" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Deskripsi Produk</label>
            <textarea id="deskripsi" name="deskripsi" rows="3"
                      placeholder="Contoh: Bahan adem, potongan nyaman dipakai sehari-hari, jahitan rapi..."
                      class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            @error('deskripsi')
                <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-[18px]">
            <div>
                <label for="harga" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" 
                       value="{{ old('harga', $produk->harga) }}"
                       class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
                @error('harga')
                    <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="stok" class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Stok Barang</label>
                <input type="number" id="stok" name="stok" 
                       value="{{ old('stok', $produk->stok) }}"
                       class="w-full px-[14px] py-[10px] border border-[#90caf9] rounded-[6px] text-[14px] focus:outline-none focus:border-[#1976d2] focus:ring-[3px] focus:ring-[#1976d2]/15 transition">
                @error('stok')
                    <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-[22px]">
            <span class="block font-semibold text-[#0d47a1] mb-[6px] text-[14px]">Gambar Produk</span>
            
            <div id="preview-container" class="{{ $produk->gambar ? 'flex' : 'hidden' }} mb-3 items-center p-3 bg-[#f0f6ff] border border-[#90caf9] rounded-[6px]">
                <div class="relative inline-block">
                    <img id="preview-gambar" 
                         src="{{ $produk->gambar ? asset('img/' . $produk->gambar) : '#' }}" 
                         alt="{{ $produk->nama_produk }}" 
                         class="w-24 h-24 object-cover rounded-[6px] border border-[#1976d2] bg-white">
                    <button type="button" onclick="hapusGambarEdit()" title="Hapus gambar"
                            class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-white text-[#1e293b] hover:text-rose-600 border border-[#cbd5e1] flex items-center justify-center text-[15px] font-bold leading-none cursor-pointer transition">
                        &times;
                    </button>
                </div>
            </div>

            <div class="w-full px-[14px] py-[8px] border border-[#90caf9] rounded-[6px] bg-[#f8fbff] flex items-center gap-3 flex-wrap">
                <label for="gambar" class="inline-block py-1.5 px-3.5 rounded-[5px] text-[13px] font-semibold bg-[#1976d2] text-white hover:bg-[#0d47a1] cursor-pointer transition">
                    Choose File
                </label>
                <span id="nama-file-gambar" class="text-[13px] text-[#475569]">
                    {{ $produk->gambar ? $produk->gambar : 'Belum ada file dipilih' }}
                </span>
                <input type="file" id="gambar" name="gambar" accept="image/*" class="hidden">
            </div>
            @error('gambar')
                <div class="text-[#d32f2f] text-[13px] mt-[5px]">{{ $message }}</div>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" 
                    class="px-5 py-[10px] rounded-[6px] text-[14px] font-semibold bg-[#1976d2] hover:bg-[#0d47a1] text-white transition duration-200 cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="{{ route('produk.index') }}" 
               class="px-4 py-[10px] rounded-[6px] text-[14px] font-semibold bg-[#e3f2fd] hover:bg-[#bbdefb] text-[#0d47a1] border border-[#90caf9] transition duration-200">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const inputGambar = document.getElementById('gambar');
    const previewContainer = document.getElementById('preview-container');
    const previewGambar = document.getElementById('preview-gambar');
    const namaFileGambar = document.getElementById('nama-file-gambar');
    const hapusGambarInput = document.getElementById('hapus_gambar');

    inputGambar.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            previewGambar.src = e.target.result;
            previewContainer.classList.remove('hidden');
            previewContainer.classList.add('flex');
        };
        reader.readAsDataURL(file);

        namaFileGambar.textContent = file.name;
        hapusGambarInput.value = '0';
    });

    function hapusGambarEdit() {
        hapusGambarInput.value = '1';
        inputGambar.value = '';
        previewGambar.src = '#';
        previewContainer.classList.add('hidden');
        previewContainer.classList.remove('flex');
        namaFileGambar.textContent = 'Belum ada file dipilih';
    }
</script>
@endsection