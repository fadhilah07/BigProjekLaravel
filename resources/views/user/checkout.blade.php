<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pembelian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-2xl mx-auto p-6">

        <a href="{{ route('keranjang.index') }}"
            class="bg-red-600 text-white px-4 py-2 rounded">
            Kembali
        </a>

        <h1 class="text-2xl font-bold my-6">
            Checkout Pembelian
        </h1>

        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="font-semibold mb-4">
                Detail Pembelian
            </h2>

            @foreach ($items as $item)

                <div class="flex justify-between border-b py-3">

                    <div>

                        <p class="font-semibold">
                            {{ $item->produk->nama_produk }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Jumlah: {{ $item->jumlah }}
                        </p>

                    </div>

                    <p>
                        Rp {{ number_format($subtotals[$item->getKey()], 0, ',', '.') }}
                    </p>

                </div>

            @endforeach

            <div class="flex justify-between font-bold py-4">

                <span>Total Pembayaran</span>

                <span>
                    Rp {{ number_format($total, 0, ',', '.') }}
                </span>

            </div>

            @if ($errors->any())
                <p class="text-red-600 mb-3">
                    {{ $errors->first() }}
                </p>
            @endif

            <form action="{{ route('keranjang.checkout') }}" method="POST">

                @csrf

                @foreach ($items as $item)

                    <input type="hidden" name="keranjang_ids[]"
                        value="{{ $item->getKey() }}">

                @endforeach

                <label for="metode_pembayaran" class="block font-semibold mb-2">
                    Metode Pembayaran
                </label>

                <select name="metode_pembayaran"
                    id="metode_pembayaran"
                    class="w-full border rounded-lg p-2 mb-4"
                    required>

                    <option value="">Pilih metode pembayaran</option>

                    @foreach (['Tunai', 'Transfer', 'E-Wallet', 'Cicilan'] as $metode)

                        <option value="{{ $metode }}"
                            @selected(old('metode_pembayaran') === $metode)>
                            {{ $metode }}
                        </option>

                    @endforeach

                </select>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg">
                    Konfirmasi Pembelian
                </button>

            </form>

        </div>

    </div>

</body>

</html>