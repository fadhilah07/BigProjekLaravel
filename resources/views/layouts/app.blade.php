<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f0f6ff] text-[#1e293b] leading-relaxed font-sans antialiased">

    {{-- <nav class="bg-gradient-to-br from-[#0d47a1] to-[#1976d2] text-white px-8 py-4 flex justify-between items-center flex-wrap gap-4 shadow-[0_3px_10px_rgba(13,71,161,0.2)]">
        <h1 class="text-[20px] font-semibold tracking-wide">
            Admin
        </h1>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('produk.index') }}" 
               class="text-[#e3f2fd] text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-white/15 hover:bg-white/25 transition duration-200">
                Daftar Produk
            </a>

            <a href="{{ route('katalog.index') }}" 
               class="text-white text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-[#0288d1] hover:bg-[#01579b] border border-blue-200/35 transition duration-200">
                Katalog
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" 
                        class="text-white text-[14px] font-medium px-3.5 py-2 rounded-[6px] bg-rose-600 hover:bg-rose-700 transition duration-200 cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </nav> --}}

    <div class="max-w-[1150px] mx-auto my-[30px] px-5">
        @yield('content')
    </div>

</body>
</html>