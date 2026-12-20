<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f0f6ff] text-[#1e293b] leading-relaxed font-sans antialiased">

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
                <a href="{{ route('promo.index') }}"
                   class="inline-block px-4 py-2 rounded-[6px] text-[14px] font-semibold bg-[#0288d1] hover:bg-[#01579b] text-white border border-blue-200/40 transition duration-200">
                    Promo
                </a>
                <a href="{{ route('pembelian.index') }}"
                    class="text-[#e3f2fd] text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-white/15 hover:bg-white/25 transition duration-200">
                    Detail Pembelian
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

    <div class="max-w-[1150px] mx-auto my-[30px] px-5">
        @yield('content')
    </div>

</body>

</html>