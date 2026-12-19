<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pembelian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-xl mx-auto py-10 px-4">

        <a href="{{ route('pembelian.index') }}"
            class="bg-red-600 text-white px-4 py-2 rounded-lg">
            Kembali
        </a>

        <h1 class="text-2xl font-bold my-6">
            Edit Pembelian
        </h1>

        <div class="bg-white shadow rounded-lg p-6">

            <p class="mb-2">
                Produk: {{ $pembelian->produk->nama_produk }}
            </p>

            <p class="mb-2">
                Jumlah: {{ $pembelian->jumlah_beli }}
            </p>

            <p class="mb-2">
                Total: Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}
            </p>

            <p class="mb-4">
                Status: {{ $pembelian->status_pembayaran }}
            </p>

            <form action="{{ route('pembelian.update', $pembelian->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <label class="block font-semibold mb-2">
                    Metode Pembayaran
                </label>

                <select name="metode_pembayaran"
                    class="w-full border rounded-lg p-2 mb-4"
                    required>

                    @foreach (['Tunai', 'Transfer', 'E-Wallet', 'Cicilan'] as $metode)
                        <option value="{{ $metode }}"
                            @selected(old('metode_pembayaran', $pembelian->metode_pembayaran) === $metode)>
                            {{ $metode }}
                        </option>
                    @endforeach

                </select>

                @error('metode_pembayaran')
                    <p class="mb-3 text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</body>
</html>