<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Portal Desa Rejosari')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen flex">
    @php
        $r = request()->route()?->getName() ?? '';
        $navItems = [
            ['route' => 'admin.dashboard', 'prefix' => 'admin.dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.berita.index', 'prefix' => 'admin.berita.', 'label' => 'Berita Desa'],
            ['route' => 'admin.banners.index', 'prefix' => 'admin.banners.', 'label' => 'Info Terkini'],
            ['route' => 'admin.pejabat.index', 'prefix' => 'admin.pejabat.', 'label' => 'Perangkat Desa'],
            ['route' => 'admin.kegiatan.index', 'prefix' => 'admin.kegiatan.', 'label' => 'Agenda Kegiatan'],
            ['route' => 'admin.galeri.index', 'prefix' => 'admin.galeri.', 'label' => 'Galeri Foto'],
            ['route' => 'admin.pelapak.index', 'prefix' => 'admin.pelapak.', 'label' => 'Pelapak UMKM'],
            ['route' => 'admin.produk.index', 'prefix' => 'admin.produk.', 'label' => 'Produk Lapak'],
            ['route' => 'admin.monografi.edit', 'prefix' => 'admin.monografi.', 'label' => 'Data Monografi'],
            ['route' => 'admin.saran.index', 'prefix' => 'admin.saran.', 'label' => 'Saran & Aduan'],
            ['route' => 'admin.newsletter.index', 'prefix' => 'admin.newsletter.', 'label' => 'Newsletter'],
        ];
    @endphp

    {{-- Sidebar --}}
    <aside class="w-64 bg-gradient-to-b from-[#144722] via-[#1a5c2a] to-emerald-950 text-white hidden md:flex flex-col shrink-0 shadow-lg">
        <div class="p-5 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10 object-contain bg-white/15 p-1.5 rounded-xl" />
            <div>
                <span class="block text-sm font-black uppercase tracking-tight">Admin Rejosari</span>
                <span class="block text-[10px] text-emerald-200/90">Sistem Informasi Desa</span>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            @foreach($navItems as $item)
                @php $active = $r === $item['prefix'] || str_starts_with($r, $item['prefix']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="block px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $active ? 'bg-white text-[#1a5c2a] shadow-sm font-bold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-all">
                Lihat Portal Publik
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-xl bg-red-600/85 hover:bg-red-600 text-xs font-semibold text-white transition-all cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-black text-gray-900 tracking-tight">@yield('heading', 'Dashboard Admin')</h1>
                <p class="text-xs text-gray-500">Pemerintah Desa Rejosari &bull; Panel Manajemen Konten &amp; Data Resmi</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="md:hidden text-xs font-semibold text-[#1a5c2a] underline">Portal</a>
                <div class="flex items-center gap-2.5 bg-emerald-50 border border-emerald-100 px-3.5 py-1.5 rounded-xl">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <div class="text-right">
                        <span class="block text-xs font-bold text-emerald-950 leading-tight">{{ auth()->user()?->name }}</span>
                        @if(auth()->user()?->username)
                            <span class="block text-[10px] text-emerald-700 leading-tight">{{ '@' . auth()->user()->username }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        {{-- Mobile quick nav --}}
        <div class="md:hidden bg-[#1a5c2a] px-3 py-2 flex gap-2 overflow-x-auto text-xs text-white">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="px-3 py-1 rounded-lg whitespace-nowrap bg-white/10">{{ $item['label'] }}</a>
            @endforeach
        </div>

        <main class="flex-1 p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-sm font-semibold shadow-xxs">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-xs space-y-1 shadow-xxs">
                    @foreach($errors->all() as $error)
                        <div>&bull; {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
