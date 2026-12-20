<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembelian</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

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
    <div class="max-w-[1150px] mx-auto my-[30px] px-5">
        @yield('content')
    </div>
</main>

</body>
</html>