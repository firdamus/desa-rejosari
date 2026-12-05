<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $villageName = $siteSettings['village_name'] ?? 'Desa Rejosari';
        $districtName = $siteSettings['district_name'] ?? 'Kec. Belitang Jaya';
        $logoUrl = asset(ltrim($siteSettings['logo'] ?? '/images/logo.png', '/'));
        $metaTitle = trim($__env->yieldContent('title')) ?: "Portal Resmi {$villageName} — {$districtName}";
        $metaDesc = trim($__env->yieldContent('meta_description')) ?: ($siteSettings['meta_description'] ?? '');
        $ogImageRaw = trim($__env->yieldContent('og_image')) ?: '/images/kantor-desa-rejosari-baru.jpg';
        $ogImage = str_starts_with($ogImageRaw, 'http') ? $ogImageRaw : asset(ltrim($ogImageRaw, '/'));
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:title" content="{{ $metaTitle }}" />
    <meta property="og:description" content="{{ $metaDesc }}" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="Portal {{ $villageName }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $metaTitle }}" />
    <meta name="twitter:description" content="{{ $metaDesc }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50/80 flex flex-col">
    @php
        $routeName = request()->route()?->getName() ?? '';
        $isHome = in_array($routeName, ['home', 'banner.show']);
        $isBerita = str_starts_with($routeName, 'berita.');
        $isMonografi = str_starts_with($routeName, 'monografi.');
        $isApbdes = str_starts_with($routeName, 'apbdes.');
        $isSurat = str_starts_with($routeName, 'surat.');
        $isTentang = str_starts_with($routeName, 'tentang.') || in_array($routeName, ['pejabat.show', 'galeri.show']);
        $isLapak = str_starts_with($routeName, 'lapak.') || $routeName === 'pelapak.show';
        $currentSub = request()->route('sub');
    @endphp

    {{-- Main Navigation --}}
    <nav class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm print:hidden" id="main-navigation">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-18 items-center py-3">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo {{ $villageName }}"
                        class="h-11 w-11 object-contain"
                    />
                    <div>
                        <span class="block text-sm font-black text-[#1a5c2a] font-sans tracking-tight uppercase leading-tight">{{ $villageName }}</span>
                        <span class="block text-[10px] text-gray-500 font-semibold tracking-wide leading-tight uppercase">{{ $districtName }}</span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('home') }}"
                       class="relative flex items-center px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ $isHome ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                        <span>Beranda</span>
                        @if($isHome)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                    </a>

                    <a href="{{ route('berita.index') }}"
                       class="relative flex items-center px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ $isBerita ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                        <span>Berita</span>
                        @if($isBerita)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                    </a>

                    {{-- Dropdown Monografi --}}
                    <div class="relative">
                        <button type="button" data-dropdown-toggle="dropdown-monografi"
                                class="flex items-center space-x-1.5 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 cursor-pointer focus:outline-none {{ $isMonografi || $isApbdes ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                            <span>Data Desa</span>
                            <svg data-chevron class="h-3.5 w-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        @if($isMonografi || $isApbdes)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                        <div id="dropdown-monografi" data-dropdown-menu class="hidden absolute top-full left-0 mt-1 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            @foreach(['kependudukan' => 'Monografi Kependudukan', 'sosial-ekonomi' => 'Sosial Ekonomi', 'prasarana' => 'Sarana & Prasarana'] as $subKey => $subLabel)
                                <a href="{{ route('monografi.index', $subKey) }}"
                                   class="block w-full text-left px-4 py-2.5 text-sm font-medium transition-colors hover:bg-emerald-50 hover:text-[#1a5c2a] {{ $isMonografi && ($currentSub ?? 'kependudukan') === $subKey ? 'text-[#1a5c2a] bg-emerald-50 font-semibold' : 'text-gray-700' }}">
                                    {{ $subLabel }}
                                </a>
                            @endforeach
                            <a href="{{ route('apbdes.index') }}"
                               class="block w-full text-left px-4 py-2.5 text-sm font-medium border-t border-gray-100 transition-colors hover:bg-emerald-50 hover:text-[#1a5c2a] {{ $isApbdes ? 'text-[#1a5c2a] bg-emerald-50 font-semibold' : 'text-gray-700' }}">
                                Transparansi APBDes
                            </a>
                        </div>
                    </div>

                    {{-- Dropdown Tentang Desa --}}
                    <div class="relative">
                        <button type="button" data-dropdown-toggle="dropdown-tentang"
                                class="flex items-center space-x-1.5 px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 cursor-pointer focus:outline-none {{ $isTentang ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                            <span>Tentang Desa</span>
                            <svg data-chevron class="h-3.5 w-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        @if($isTentang)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                        <div id="dropdown-tentang" data-dropdown-menu class="hidden absolute top-full left-0 mt-1 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            @foreach(['profil-sejarah' => 'Profil & Sejarah', 'pemerintahan' => 'Pemerintahan', 'kegiatan' => 'Kegiatan', 'galeri' => 'Galeri', 'saran' => 'Saran & Aduan'] as $subKey => $subLabel)
                                <a href="{{ route('tentang.index', $subKey) }}"
                                   class="block w-full text-left px-4 py-2.5 text-sm font-medium transition-colors hover:bg-emerald-50 hover:text-[#1a5c2a] {{ $isTentang && ($currentSub ?? 'profil-sejarah') === $subKey ? 'text-[#1a5c2a] bg-emerald-50 font-semibold' : 'text-gray-700' }}">
                                    {{ $subLabel }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('surat.index') }}"
                       class="relative flex items-center px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ $isSurat ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                        <span>Layanan Surat</span>
                        @if($isSurat)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                    </a>

                    <a href="{{ route('lapak.index') }}"
                       class="relative flex items-center px-3 py-2 rounded-lg text-sm font-semibold transition-all duration-150 {{ $isLapak ? 'text-[#1a5c2a] bg-emerald-50' : 'text-gray-700 hover:text-[#1a5c2a] hover:bg-emerald-50' }}">
                        <span>Lapak Desa</span>
                        @if($isLapak)<div class="absolute bottom-0 left-0 right-0 h-0.5 bg-[#1a5c2a] rounded-full"></div>@endif
                    </a>
                </div>

                {{-- Mobile Toggle --}}
                <div class="flex items-center lg:hidden">
                    <button type="button" id="mobile-menu-toggle" class="p-2 rounded-lg text-gray-600 hover:bg-emerald-50 focus:outline-none" aria-label="Menu">
                        <svg id="icon-menu-open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="icon-menu-close" class="h-6 w-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-navigation-menu" class="hidden lg:hidden border-t border-gray-100 bg-white">
            <div class="px-3 pt-2 pb-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isHome ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">Beranda</a>
                <a href="{{ route('berita.index') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isBerita ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">Berita</a>

                <div>
                    <button type="button" data-mobile-sub-toggle="mobile-sub-monografi" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold {{ $isMonografi || $isApbdes ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <span>Data Desa</span>
                        <svg data-mobile-chevron class="h-4 w-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="mobile-sub-monografi" class="hidden ml-4 mt-1 space-y-0.5 border-l-2 border-emerald-100 pl-3">
                        <a href="{{ route('monografi.index', 'kependudukan') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Kependudukan</a>
                        <a href="{{ route('monografi.index', 'sosial-ekonomi') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Sosial Ekonomi</a>
                        <a href="{{ route('monografi.index', 'prasarana') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Prasarana</a>
                        <a href="{{ route('apbdes.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Transparansi APBDes</a>
                    </div>
                </div>

                <div>
                    <button type="button" data-mobile-sub-toggle="mobile-sub-tentang" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold {{ $isTentang ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">
                        <span>Tentang Desa</span>
                        <svg data-mobile-chevron class="h-4 w-4 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="mobile-sub-tentang" class="hidden ml-4 mt-1 space-y-0.5 border-l-2 border-emerald-100 pl-3">
                        <a href="{{ route('tentang.index', 'profil-sejarah') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Profil &amp; Sejarah</a>
                        <a href="{{ route('tentang.index', 'pemerintahan') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Pemerintahan</a>
                        <a href="{{ route('tentang.index', 'kegiatan') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Kegiatan</a>
                        <a href="{{ route('tentang.index', 'galeri') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Galeri</a>
                        <a href="{{ route('tentang.index', 'saran') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]">Saran &amp; Aduan</a>
                    </div>
                </div>

                <a href="{{ route('surat.index') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isSurat ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">Layanan Surat</a>
                <a href="{{ route('lapak.index') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isLapak ? 'bg-emerald-50 text-[#1a5c2a]' : 'text-gray-700 hover:bg-gray-50' }}">Lapak Desa</a>
            </div>
        </div>
    </nav>

    @if(session('newsletter_success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4 print:hidden">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                <span>{{ session('newsletter_success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->newsletter->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4 print:hidden">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium">
                @foreach($errors->newsletter->all() as $err)
                    <div>&bull; {{ $err }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <main class="flex-grow w-full">
        <div class="page-transition">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-[#1a5c2a] border-t border-[#134520] py-12 mt-16 text-white print:hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="h-14 w-14 rounded-xl bg-white/10 flex items-center justify-center">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $villageName }}" class="h-10 w-10 object-contain" />
                    </div>
                    <div>
                        <span class="block text-base font-black text-white uppercase tracking-tight">Pemerintah {{ $villageName }}</span>
                        <span class="block text-xs text-emerald-200">{{ $districtName }}, {{ $siteSettings['regency_name'] ?? 'Kab. OKU Timur' }}</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-emerald-100/90">
                    Portal informasi resmi Pemerintah {{ $villageName }}, {{ $districtName }}, {{ $siteSettings['regency_name'] ?? 'Kabupaten OKU Timur' }}, {{ $siteSettings['province_name'] ?? 'Sumatera Selatan' }}. Menyajikan layanan surat online, data monografi, transparansi APBDes, agenda warga, serta etalase UMKM lokal secara transparan.
                </p>
                @php
                    $socials = [
                        'facebook' => ['url' => $siteSettings['social_facebook'] ?? '', 'label' => 'Facebook', 'hover' => 'hover:bg-[#1877F2]'],
                        'instagram' => ['url' => $siteSettings['social_instagram'] ?? '', 'label' => 'Instagram', 'hover' => 'hover:bg-gradient-to-br hover:from-[#833ab4] hover:via-[#fd1d1d] hover:to-[#fcb045]'],
                        'youtube' => ['url' => $siteSettings['social_youtube'] ?? '', 'label' => 'YouTube', 'hover' => 'hover:bg-[#FF0000]'],
                        'tiktok' => ['url' => $siteSettings['social_tiktok'] ?? '', 'label' => 'TikTok', 'hover' => 'hover:bg-[#010101]'],
                    ];
                    $activeSocials = array_filter($socials, fn ($s) => ! empty($s['url']));
                @endphp
                @if(! empty($activeSocials))
                    <div class="space-y-2">
                        <p class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Ikuti Kami</p>
                        <div class="flex items-center gap-2">
                            @foreach($activeSocials as $key => $soc)
                                <a href="{{ $soc['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $soc['label'] }}" class="w-9 h-9 rounded-xl bg-white/10 {{ $soc['hover'] }} flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg">
                                    @if($key === 'facebook')
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    @elseif($key === 'instagram')
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    @elseif($key === 'youtube')
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                    @else
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/></svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="font-bold text-white text-sm uppercase tracking-wider border-b border-white/10 pb-2">Menu Portal</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('berita.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Berita Desa</a></li>
                    <li><a href="{{ route('monografi.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Data Monografi</a></li>
                    <li><a href="{{ route('apbdes.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Transparansi APBDes</a></li>
                    <li><a href="{{ route('surat.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Layanan Surat Online</a></li>
                    <li><a href="{{ route('tentang.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Tentang Desa</a></li>
                    <li><a href="{{ route('lapak.index') }}" class="hover:text-white text-emerald-200 font-medium transition-colors">Lapak UMKM Desa</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h4 class="font-bold text-white text-sm uppercase tracking-wider border-b border-white/10 pb-2">Hubungi Kami</h4>
                <ul class="space-y-2 text-sm text-emerald-100 font-medium">
                    <li>{{ $siteSettings['address'] }}</li>
                    <li>Telp: {{ $siteSettings['phone'] }}</li>
                    <li>Email: {{ $siteSettings['email'] }}</li>
                    <li class="pt-2 border-t border-emerald-700/40 text-xs">
                        <span class="block font-bold text-white">Jam Layanan:</span>
                        <span class="text-emerald-200">{{ $siteSettings['service_hours'] }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-5 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="text-xs text-emerald-200/70">&copy; {{ date('Y') }} {{ $villageName }}. Hak cipta dilindungi undang-undang.</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('sitemap') }}" class="text-[11px] text-emerald-200/45 hover:text-emerald-100 transition-colors">Sitemap</a>
                <a href="{{ route('admin.login') }}" class="text-[11px] text-emerald-200/45 hover:text-emerald-100 transition-colors">Login Admin</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
