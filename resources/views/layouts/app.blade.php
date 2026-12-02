<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'arcade 11 rpl')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#0c0e11] text-[#f4f5ef] font-[Inter]">

    <header class="border-b border-[#2b3038]">
        <nav class="max-w-[1440px] mx-auto px-6 lg:px-20 h-[89px] grid grid-cols-[1fr_auto_1fr] items-center">

            {{-- Logo --}}
            <a href="{{ route('beranda') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-[10px] bg-[#d3f86a] grid place-items-center text-[#0c0e11]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="6" x2="10" y1="11" y2="11"/><line x1="8" x2="8" y1="9" y2="13"/>
                        <line x1="15" x2="15.01" y1="12" y2="12"/><line x1="18" x2="18.01" y1="10" y2="10"/>
                        <path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258A4 4 0 0 0 17.32 5z"/>
                    </svg>
                </span>
                <span class="font-['Space_Grotesk'] text-xl font-bold">arcade 11 rpl</span>
            </a>

            {{-- Menu tengah --}}
            <div class="hidden md:flex gap-9 text-sm">
                <a href="{{ route('beranda') }}"
                   class="{{ request()->routeIs('beranda') ? 'text-[#d3f86a] font-semibold' : 'text-[#a0a6af] hover:text-[#d3f86a]' }}">Beranda</a>
                <a href="{{ route('katalog') }}"
                   class="{{ request()->routeIs('katalog', 'game.show') ? 'text-[#d3f86a] font-semibold' : 'text-[#a0a6af] hover:text-[#d3f86a]' }}">Katalog</a>
                <a href="{{ url('/#tentang') }}" class="text-[#a0a6af] hover:text-[#d3f86a]">Tentang kelas</a>
            </div>

            {{-- Aksi akun --}}
            <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.games.index') }}"
                           class="hidden lg:inline-flex bg-[#232b10] text-[#d3f86a] border border-[#3a4618] rounded-full px-4 py-2.5">Panel admin</a>
                    @else
                        <a href="{{ url('/laporan') }}"
                           class="hidden lg:inline-flex bg-[#15181d] text-[#a0a6af] rounded-full px-4 py-2.5">✦ Buat Laporan?</a>
                    @endif
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button class="border border-[#2b3038] rounded-full px-4 py-2.5">Keluar</button>
                    </form>
                @else
                    <a href="{{ url('/laporan') }}"
                       class="hidden lg:inline-flex bg-[#15181d] text-[#a0a6af] rounded-full px-4 py-2.5">✦ Buat Laporan?</a>
                    <a href="{{ url('/login') }}" class="border border-[#2b3038] rounded-full px-4 py-2.5">Masuk</a>
                    <a href="{{ url('/register') }}" class="bg-[#d3f86a] text-[#0c0e11] rounded-full px-4 py-2.5">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[#2b3038]">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-20 py-8 grid gap-4 md:grid-cols-3 items-center text-xs text-[#a0a6af]">
            <div>
                <p class="font-['Space_Grotesk'] text-xl font-bold text-[#f4f5ef]">arcade 11 rpl</p>
                <p class="mt-1">Belajar. Berkolaborasi. Bikin seru.</p>
            </div>
            <p class="md:text-center">Dibuat dengan semangat oleh XI RPL / 2026</p>
            <p class="md:text-right font-semibold text-[#d3f86a]">GG F#CKIN EZ</p>
        </div>
    </footer>

</body>
</html>
