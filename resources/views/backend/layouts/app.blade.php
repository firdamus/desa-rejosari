<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — Portal ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-crisp bg-slate-100/90 min-h-screen flex">
    @php
        $r = request()->route()?->getName() ?? '';
        $navItems = [
            ['route' => 'admin.dashboard', 'prefix' => 'admin.dashboard', 'label' => 'Dashboard'],
            ['route' => 'admin.settings.edit', 'prefix' => 'admin.settings.', 'label' => 'Pengaturan & Geotagging'],
            ['route' => 'admin.hero-slides.index', 'prefix' => 'admin.hero-slides.', 'label' => 'Hero Slider'],
            ['route' => 'admin.surat.index', 'prefix' => 'admin.surat.', 'label' => 'Layanan Surat'],
            ['route' => 'admin.berita.index', 'prefix' => 'admin.berita.', 'label' => 'Berita Desa'],
            ['route' => 'admin.banners.index', 'prefix' => 'admin.banners.', 'label' => 'Info Terkini'],
            ['route' => 'admin.pejabat.index', 'prefix' => 'admin.pejabat.', 'label' => 'Perangkat Desa'],
            ['route' => 'admin.kegiatan.index', 'prefix' => 'admin.kegiatan.', 'label' => 'Agenda Kegiatan'],
            ['route' => 'admin.galeri.index', 'prefix' => 'admin.galeri.', 'label' => 'Galeri Foto'],
            ['route' => 'admin.pelapak.index', 'prefix' => 'admin.pelapak.', 'label' => 'Pelapak UMKM'],
            ['route' => 'admin.produk.index', 'prefix' => 'admin.produk.', 'label' => 'Produk Lapak'],
            ['route' => 'admin.monografi.edit', 'prefix' => 'admin.monografi.', 'label' => 'Data Monografi'],
            ['route' => 'admin.saran.index', 'prefix' => 'admin.saran.', 'label' => 'Saran & Aduan'],
            ['route' => 'admin.users.index', 'prefix' => 'admin.users.', 'label' => 'Akun Admin'],
            ['route' => 'admin.profile', 'prefix' => 'admin.profile', 'label' => 'Profil & Sandi'],
        ];
    @endphp

    {{-- Desktop Sidebar (>= 1024px, tanpa scroll internal) --}}
    <aside class="w-64 bg-gradient-to-b from-[#144722] via-[#1a5c2a] to-emerald-950 text-white hidden lg:flex flex-col shrink-0 shadow-lg">
        <div class="p-5 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset(ltrim($siteSettings['logo'] ?? '/images/logo.png', '/')) }}" alt="Logo" class="h-10 w-10 object-contain bg-white/15 p-1.5 rounded-xl" />
            <div class="min-w-0">
                <span class="block text-sm font-black uppercase tracking-tight truncate">Admin {{ str_replace('Desa ', '', $siteSettings['village_name'] ?? 'Rejosari') }}</span>
                <span class="block text-[10px] text-emerald-200/90">Sistem Informasi Desa</span>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1">
            @foreach($navItems as $item)
                @php $active = $r === $item['prefix'] || str_starts_with($r, $item['prefix']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="block px-4 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $active ? 'bg-white text-[#1a5c2a] shadow-sm font-bold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center px-3 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition-all">
                Lihat Portal Publik
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3 py-2.5 rounded-xl bg-red-600/90 hover:bg-red-600 text-xs font-semibold text-white transition-all cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile & Tablet Slide-Over Drawer (< 1024px) --}}
    <div id="admin-drawer-overlay" class="hidden fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>
    <aside id="admin-drawer" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-gradient-to-b from-[#144722] via-[#1a5c2a] to-emerald-950 text-white flex flex-col shadow-2xl transform -translate-x-full transition-transform duration-300 lg:hidden">
        <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset(ltrim($siteSettings['logo'] ?? '/images/logo.png', '/')) }}" alt="Logo" class="h-9 w-9 object-contain bg-white/15 p-1 rounded-xl shrink-0" />
                <div class="min-w-0">
                    <span class="block text-sm font-black uppercase tracking-tight truncate">Admin {{ str_replace('Desa ', '', $siteSettings['village_name'] ?? 'Rejosari') }}</span>
                    <span class="block text-[10px] text-emerald-200/90">Menu Navigasi</span>
                </div>
            </div>
            <button type="button" id="admin-drawer-close" aria-label="Tutup menu" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white cursor-pointer">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            @foreach($navItems as $item)
                @php $active = $r === $item['prefix'] || str_starts_with($r, $item['prefix']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="block px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ $active ? 'bg-white text-[#1a5c2a] shadow-sm font-bold' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center px-3 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white">
                Lihat Portal Publik
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-xs font-bold text-white cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-slate-300 px-3 sm:px-6 py-3.5 flex items-center justify-between gap-2 sm:gap-3">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <button type="button" id="admin-drawer-open" aria-label="Buka menu navigasi"
                        class="lg:hidden p-2 rounded-xl border border-slate-300 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-[#1a5c2a] shrink-0 cursor-pointer">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-lg font-black text-gray-900 tracking-tight truncate">@yield('heading', 'Dashboard Admin')</h1>
                    <p class="text-[10px] sm:text-xs text-gray-500 truncate">Pemerintah {{ $siteSettings['village_name'] ?? 'Desa Rejosari' }} &bull; {{ $siteSettings['district_name'] ?? 'Kec. Belitang Jaya' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="lg:hidden text-[11px] sm:text-xs font-bold text-[#1a5c2a] px-2.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200">Portal</a>
                <a href="{{ route('admin.profile') }}" class="flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 sm:px-3 py-1.5 rounded-xl transition-colors">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                    <div class="text-right hidden sm:block">
                        <span class="block text-xs font-bold text-emerald-950 leading-tight">{{ auth()->user()?->name }}</span>
                        @if(auth()->user()?->username)
                            <span class="block text-[10px] text-emerald-700 leading-tight">{{ '@' . auth()->user()->username }}</span>
                        @endif
                    </div>
                    <span class="sm:hidden text-[11px] font-bold text-emerald-950">Profil</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="lg:hidden">
                    @csrf
                    <button type="submit" class="px-2.5 sm:px-3 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-[11px] sm:text-xs font-bold cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        {{-- Tablet & Mobile quick horizontal nav pills --}}
        <div class="lg:hidden bg-[#1a5c2a] px-3 py-2 flex gap-2 overflow-x-auto touch-scroll text-xs text-white border-b border-emerald-900/30">
            @foreach($navItems as $item)
                @php $active = $r === $item['prefix'] || str_starts_with($r, $item['prefix']); @endphp
                <a href="{{ route($item['route']) }}" class="px-3 py-1.5 rounded-lg whitespace-nowrap shrink-0 transition-colors {{ $active ? 'bg-white text-[#1a5c2a] font-bold shadow-xs' : 'bg-white/10 hover:bg-white/20' }}">{{ $item['label'] }}</a>
            @endforeach
        </div>

        <main class="flex-1 p-3.5 sm:p-6 lg:p-8 space-y-5 sm:space-y-6 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-xxs">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-xs space-y-1 shadow-xxs">
                    @foreach($errors->all() as $error)
                        <div>&bull; {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Mobile & Tablet admin drawer toggle
        const drawer = document.getElementById('admin-drawer');
        const overlay = document.getElementById('admin-drawer-overlay');
        const openBtn = document.getElementById('admin-drawer-open');
        const closeBtn = document.getElementById('admin-drawer-close');

        function openDrawer() {
            drawer?.classList.remove('-translate-x-full');
            overlay?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
        function closeDrawer() {
            drawer?.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        openBtn?.addEventListener('click', openDrawer);
        closeBtn?.addEventListener('click', closeDrawer);
        overlay?.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDrawer();
        });

        // Live image upload preview across admin forms
        document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
            input.addEventListener('change', () => {
                const targetId = input.getAttribute('data-preview-target');
                const img = document.getElementById(targetId);
                if (img && input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            });
        });

        // Lightweight WYSIWYG rich-text toolbar for admin textareas
        document.querySelectorAll('[data-wysiwyg]').forEach((wrapper) => {
            const editor = wrapper.querySelector('[data-wysiwyg-editor]');
            const textarea = wrapper.querySelector('[data-wysiwyg-input]');
            if (!editor || !textarea) return;

            const sync = () => {
                textarea.value = editor.innerHTML.trim();
            };

            wrapper.querySelectorAll('[data-cmd]').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const cmd = btn.getAttribute('data-cmd');
                    const val = btn.getAttribute('data-val') || null;
                    editor.focus();
                    document.execCommand(cmd, false, val);
                    sync();
                });
            });

            editor.addEventListener('input', sync);
            editor.closest('form')?.addEventListener('submit', sync);
        });
    });
    </script>
    @stack('scripts')
</body>
</html>
