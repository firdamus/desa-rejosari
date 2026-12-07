@extends('frontend.layouts.app')

@section('title', 'Beranda — Portal Resmi ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6">
    <div class="space-y-8 sm:space-y-12 pb-12 sm:pb-16" id="home-section-container">

        {{-- HERO: MAIN CONTENT SHOWCASE --}}
        <section class="relative rounded-2xl sm:rounded-3xl overflow-hidden bg-gradient-to-br from-white via-emerald-50/45 to-amber-50/30 border border-slate-300 shadow-sm" id="hero-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 items-stretch lg:min-h-[520px]">
                {{-- Left Institutional Overview --}}
                <div class="lg:col-span-6 p-5 sm:p-8 lg:p-12 flex flex-col items-start justify-center space-y-5 sm:space-y-6 scroll-reveal-left">
                    <div class="inline-flex items-center gap-2 bg-white border border-emerald-300 px-3 py-1.5 rounded-full shadow-xxs max-w-full">
                        <span class="w-2 h-2 rounded-full bg-[#1a5c2a] inline-block animate-pulse shrink-0"></span>
                        <p class="text-[#1a5c2a] text-[10px] sm:text-xs font-bold tracking-wide uppercase truncate">{{ $siteSettings['hero_badge'] }}</p>
                    </div>

                    <div class="space-y-2.5 sm:space-y-3">
                        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-gray-950 leading-[1.14] tracking-tight">
                            {{ $siteSettings['hero_title'] }}
                            <span class="text-[#1a5c2a] block mt-1">{{ $siteSettings['village_name'] }}</span>
                        </h1>
                        <p class="text-gray-600 text-xs sm:text-sm lg:text-[15px] leading-relaxed max-w-xl">
                            {{ $siteSettings['hero_subtitle'] }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 sm:gap-3 pt-1 w-full sm:w-auto">
                        <a href="{{ route('surat.index') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all text-sm">
                            <span>Layanan Surat Online</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('lapak.index') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-emerald-300 text-[#1a5c2a] hover:border-[#1a5c2a] hover:bg-emerald-50 font-semibold rounded-xl shadow-xxs transition-all text-sm">
                            <span>Jelajahi Lapak UMKM</span>
                        </a>
                    </div>

                    {{-- Key Value Highlights --}}
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3 w-full pt-4 border-t border-slate-300">
                        <div>
                            <span class="block text-[11px] sm:text-xs font-extrabold text-[#1a5c2a]">Transparan</span>
                            <span class="block text-[10px] sm:text-[11px] text-gray-500 mt-0.5">Data &amp; publikasi resmi</span>
                        </div>
                        <div>
                            <span class="block text-[11px] sm:text-xs font-extrabold text-[#1a5c2a]">Terintegrasi</span>
                            <span class="block text-[10px] sm:text-[11px] text-gray-500 mt-0.5">Layanan surat digital</span>
                        </div>
                        <div>
                            <span class="block text-[11px] sm:text-xs font-extrabold text-[#1a5c2a]">Inklusif</span>
                            <span class="block text-[10px] sm:text-[11px] text-gray-500 mt-0.5">Dukung UMKM warga</span>
                        </div>
                    </div>
                </div>

                {{-- Right: Hero Visual Slider --}}
                <div class="lg:col-span-6 relative h-[260px] sm:h-[360px] lg:h-auto lg:min-h-[520px] bg-gray-900 overflow-hidden scroll-reveal-right" id="hero-slider">
                    @foreach($heroSlides as $idx => $slide)
                        <div data-slide="{{ $idx }}" class="hero-slide absolute inset-0 transition-opacity duration-1000 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-black/30 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-8 z-10">
                                <span class="inline-block px-2.5 py-1 bg-amber-400 text-gray-950 text-[10px] font-black tracking-wider uppercase rounded-md mb-2 shadow-sm">{{ $slide['tag'] }}</span>
                                <h2 class="text-white font-extrabold text-base sm:text-xl leading-snug mb-1">{{ $slide['title'] }}</h2>
                                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed line-clamp-2 max-w-lg">{{ $slide['subtitle'] }}</p>
                                <a href="{{ $slide['route'] }}" class="mt-3 sm:mt-4 inline-flex items-center gap-1.5 text-xs text-white bg-white/15 backdrop-blur-xs border border-white/35 px-3.5 py-2 rounded-lg hover:bg-white/25 transition-all font-semibold">
                                    {{ $slide['label'] ?? 'Baca Selengkapnya' }} &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" id="hero-prev" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-20 bg-black/35 hover:bg-black/60 backdrop-blur-xs text-white rounded-full p-2 sm:p-2.5 transition-all cursor-pointer" aria-label="Sebelumnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="hero-next" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-20 bg-black/35 hover:bg-black/60 backdrop-blur-xs text-white rounded-full p-2 sm:p-2.5 transition-all cursor-pointer" aria-label="Berikutnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <div class="absolute bottom-5 right-5 flex gap-1.5 z-20">
                        @foreach($heroSlides as $idx => $slide)
                            <button type="button" data-slide-dot="{{ $idx }}" class="hero-dot rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-6 h-1.5 bg-amber-400' : 'w-1.5 h-1.5 bg-white/55' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- TENTANG DESA + LAYANAN CEPAT --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 scroll-reveal">
            <div class="lg:col-span-8 bg-white border border-slate-300 rounded-2xl p-5 sm:p-8 shadow-sm flex flex-col md:flex-row gap-6 items-center">
                <div class="flex-1 space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Profil Singkat Wilayah</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 mt-1 flex items-center gap-2.5">
                            <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block shrink-0"></span>
                            Tentang {{ $siteSettings['village_name'] }}
                        </h2>
                    </div>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                        {{ $siteSettings['about_short'] }}
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold border border-emerald-200">Tata Kelola Akuntabel</span>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold border border-emerald-200">Potensi Agraris &amp; Pangan</span>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[11px] font-semibold border border-amber-200">Pemberdayaan UMKM</span>
                    </div>
                    <div class="pt-1">
                        <a href="{{ route('tentang.index', 'profil-sejarah') }}"
                           class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-all">
                            Pelajari Profil &amp; Sejarah &rarr;
                        </a>
                    </div>
                </div>
                <div class="w-full md:w-56 h-48 sm:h-56 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative border border-slate-300">
                    <img src="{{ asset('images/kantor-desa-rejosari-baru.jpg') }}" alt="Kantor {{ $siteSettings['village_name'] }}" class="w-full h-full object-cover" />
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent p-3">
                        <span class="text-[10px] font-bold text-white block">Kantor Pemerintah Desa</span>
                        <span class="text-[10px] text-emerald-200 block">{{ $siteSettings['district_name'] }}, OKU Timur</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white border border-slate-300 rounded-2xl p-5 sm:p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Akses Masyarakat</span>
                        <h2 class="text-lg sm:text-xl font-black text-gray-900 mt-1 flex items-center gap-2">
                            <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block shrink-0"></span>
                            Layanan Cepat
                        </h2>
                    </div>
                    @php
                        $layananCepat = [
                            ['label' => 'Surat Pengantar', 'route' => route('surat.index', ['jenis' => 'Surat Pengantar RT/RW & Desa']), 'icon' => 'doc'],
                            ['label' => 'Surat Keterangan', 'route' => route('surat.index', ['jenis' => 'Surat Keterangan Domisili']), 'icon' => 'doc'],
                            ['label' => 'Aspirasi Warga', 'route' => route('tentang.index', 'saran'), 'icon' => 'users'],
                            ['label' => 'Lapak UMKM', 'route' => route('lapak.index'), 'icon' => 'shop'],
                            ['label' => 'Berita & Info', 'route' => route('berita.index'), 'icon' => 'megaphone'],
                            ['label' => 'Data Monografi', 'route' => route('monografi.index'), 'icon' => 'info'],
                        ];
                    @endphp
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach($layananCepat as $layanan)
                            <a href="{{ $layanan['route'] }}"
                               class="flex flex-col items-center justify-center gap-1.5 p-3 bg-slate-50 border border-slate-300 rounded-xl hover:border-[#1a5c2a] hover:bg-emerald-50 hover:-translate-y-0.5 transition-all group">
                                <div class="p-2 bg-white group-hover:bg-emerald-100 rounded-lg shadow-xxs transition-colors text-[#1a5c2a]">
                                    @if($layanan['icon'] === 'doc')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @elseif($layanan['icon'] === 'users')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    @elseif($layanan['icon'] === 'shop')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    @elseif($layanan['icon'] === 'megaphone')
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                                    @else
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </div>
                                <span class="text-[11px] font-semibold text-gray-700 text-center leading-tight">{{ $layanan['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('tentang.index', 'saran') }}"
                   class="w-full py-2.5 border-2 border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                    Sampaikan Aspirasi &amp; Pengaduan &rarr;
                </a>
            </div>
        </section>

        {{-- STATISTIK DESA --}}
        <section class="bg-gradient-to-r from-[#123d1d] via-[#1a5c2a] to-emerald-800 rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-lg scroll-reveal-scale">
            <div class="text-center mb-5 sm:mb-6 space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300">Ringkasan Data Monografi</span>
                <h3 class="text-white font-black text-xl sm:text-2xl tracking-tight">{{ $siteSettings['village_name'] }} dalam Angka</h3>
                <p class="text-xs text-emerald-100/80">Gambaran umum kependudukan dan pembagian wilayah administratif {{ $siteSettings['village_name'] }}</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-4 text-center text-white">
                    <div class="text-xl sm:text-3xl font-black tracking-tight">{{ number_format($kependudukan['totalPopulation'] ?? 4824, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold mt-1">Penduduk</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Jiwa Terdaftar</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-4 text-center text-white">
                    <div class="text-xl sm:text-3xl font-black tracking-tight">{{ number_format($kependudukan['totalKK'] ?? 1248, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold mt-1">Kepala Keluarga</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Kartu Keluarga</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-4 text-center text-white">
                    <div class="text-xl sm:text-3xl font-black tracking-tight">{{ $sarana['areaSize'] ?? '412,5 Ha' }}</div>
                    <div class="text-xs font-bold mt-1">Luas Wilayah</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Administratif</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-4 text-center text-white">
                    <div class="text-xl sm:text-3xl font-black tracking-tight">{{ $dusunCount }}</div>
                    <div class="text-xs font-bold mt-1">Dusun</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Wilayah Dusun</div>
                </div>
                <div class="col-span-2 sm:col-span-2 lg:col-span-1 bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-4 text-center text-white">
                    <div class="text-xl sm:text-3xl font-black tracking-tight">{{ $siteSettings['rw_count'] ?? '12' }} / {{ $siteSettings['rt_count'] ?? '42' }}</div>
                    <div class="text-xs font-bold mt-1">RW / RT</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Satuan Lingkungan</div>
                </div>
            </div>
        </section>

        {{-- BERITA TERBARU + AGENDA DESA --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 scroll-reveal">
            <div class="lg:col-span-8 space-y-5">
                <div class="flex items-end justify-between border-b border-slate-300 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Publikasi Resmi</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                            <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block"></span>
                            Berita Terbaru
                        </h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="text-xs sm:text-sm text-[#1a5c2a] hover:underline font-bold flex items-center gap-1 shrink-0">
                        Lihat Semua &rarr;
                    </a>
                </div>

                @if($recentBerita->isEmpty())
                    <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-xs text-gray-400">
                        Belum ada publikasi berita desa terbaru.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach($recentBerita as $news)
                            <a href="{{ route('berita.show', $news->slug) }}"
                               class="group bg-white rounded-2xl border border-slate-300 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
                                <div class="relative h-44 overflow-hidden bg-gray-100">
                                    <img src="{{ $news->image }}" alt="{{ $news->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                    <div class="absolute top-3 left-3">
                                        <span class="px-2.5 py-0.5 bg-white/95 text-emerald-800 text-[10px] font-bold rounded-md shadow-sm">{{ $news->category }}</span>
                                    </div>
                                </div>
                                <div class="p-4 flex-1 flex flex-col gap-2">
                                    <span class="text-[11px] text-gray-400 font-medium">{{ $news->published_date }}</span>
                                    <h3 class="font-bold text-gray-900 text-sm group-hover:text-[#1a5c2a] transition-colors line-clamp-2 leading-snug">{{ $news->title }}</h3>
                                    <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed flex-1">{{ $news->description }}</p>
                                    <span class="text-xs font-bold text-[#1a5c2a] flex items-center gap-1 pt-2 border-t border-slate-200 mt-auto">Baca Selengkapnya &rarr;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-4 space-y-5">
                <div class="flex items-end justify-between border-b border-slate-300 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Jadwal Terkini</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                            <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block"></span>
                            Agenda Desa
                        </h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                    @forelse($agendaItems as $keg)
                        @php $cal = $keg->calendar_parts; @endphp
                        <div class="bg-white border border-slate-300 rounded-2xl p-4 flex gap-3.5 shadow-xs hover:shadow-md hover:border-emerald-300 transition-all">
                            <div class="flex-shrink-0 w-13 text-center">
                                <div class="bg-gradient-to-b from-[#1a5c2a] to-emerald-800 text-white rounded-xl py-2 shadow-xs">
                                    <span class="block text-lg font-black leading-none">{{ $cal['day'] }}</span>
                                    <span class="block text-[10px] font-bold uppercase text-amber-300 mt-0.5">{{ $cal['month'] }}</span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wide text-emerald-700">{{ $keg->status }}</span>
                                <h4 class="font-bold text-gray-900 text-xs leading-snug line-clamp-2 mt-0.5">{{ $keg->title }}</h4>
                                <p class="text-[11px] text-gray-400 mt-1 truncate">{{ $keg->time }} &bull; {{ $keg->location }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center text-xs text-gray-400">
                            Belum ada agenda kegiatan terjadwal.
                        </div>
                    @endforelse
                </div>
                <a href="{{ route('tentang.index', 'kegiatan') }}"
                   class="w-full py-2.5 border-2 border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                    Lihat Semua Agenda &rarr;
                </a>
            </div>
        </section>

        {{-- PETA GEOTAGGING DESA --}}
        <section class="space-y-4 sm:space-y-5 scroll-reveal">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Lokasi &amp; Geotagging Wilayah</span>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                        <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block"></span>
                        Peta Geotagging {{ $siteSettings['village_name'] }}
                    </h2>
                </div>
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-mono font-bold text-emerald-900 bg-emerald-50 border border-emerald-300 px-3 py-1.5 rounded-xl w-fit">
                    GPS: {{ $siteSettings['latitude'] }}, {{ $siteSettings['longitude'] }} &bull; {{ $siteSettings['elevation'] }}
                </span>
            </div>
            <div class="bg-white border border-slate-300 rounded-2xl overflow-hidden shadow-sm">
                <div id="home-geotag-map" class="w-full h-64 sm:h-80 lg:h-96 z-10 relative"></div>
                <div class="p-4 sm:px-6 bg-emerald-50/80 border-t border-slate-300 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex items-start sm:items-center gap-3">
                        <div class="p-2.5 bg-[#1a5c2a] rounded-xl flex-shrink-0 text-white shadow-xs">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-bold text-[#1a5c2a]">{{ $siteSettings['geotag_label'] }} &mdash; {{ $siteSettings['district_name'] }}</p>
                            <p class="text-[11px] text-gray-600">{{ $siteSettings['address'] }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
                        <a href="https://www.google.com/maps?q={{ $siteSettings['latitude'] }},{{ $siteSettings['longitude'] }}" target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl text-center transition-all">
                            Buka di Google Maps &rarr;
                        </a>
                        <a href="{{ route('monografi.index', 'prasarana') }}" class="px-3 py-2 text-xs font-bold text-[#1a5c2a] hover:underline text-center">
                            Data Prasarana
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- INFO TERKINI (Banners) --}}
        <section class="space-y-5 scroll-reveal">
            <div class="flex items-end justify-between border-b border-slate-300 pb-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Sorotan Program &amp; Pembangunan</span>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                        <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block"></span>
                        Info Terkini
                    </h2>
                </div>
            </div>
            @if($banners->isEmpty())
                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-10 text-center text-xs text-gray-400">
                    Belum ada info terkini yang dipublikasikan.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($banners as $banner)
                        <a href="{{ route('banner.show', $banner->slug) }}"
                           class="group bg-white rounded-2xl border border-slate-300 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
                            <div class="relative h-44 overflow-hidden bg-gray-100">
                                <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-0.5 bg-[#1a5c2a]/90 text-white text-[10px] font-bold rounded-md shadow-sm">{{ $banner->tag }}</span>
                                </div>
                            </div>
                            <div class="p-4 flex-1 flex flex-col gap-2">
                                <span class="text-[11px] text-gray-400 font-medium">{{ $banner->release_date }}</span>
                                <h3 class="font-bold text-gray-900 text-sm group-hover:text-[#1a5c2a] transition-colors line-clamp-2 leading-snug">{{ $banner->title }}</h3>
                                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed flex-1">{{ $banner->description }}</p>
                                <span class="text-xs font-bold text-[#1a5c2a] flex items-center gap-1 pt-2 border-t border-slate-200 mt-auto">Baca Selengkapnya &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    if (slides.length) {
        let current = 0;
        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach((s, i) => {
                s.classList.toggle('opacity-100', i === current);
                s.classList.toggle('opacity-0', i !== current);
                s.classList.toggle('pointer-events-none', i !== current);
            });
            dots.forEach((d, i) => {
                d.classList.toggle('w-6', i === current);
                d.classList.toggle('bg-amber-400', i === current);
                d.classList.toggle('w-1.5', i !== current);
                d.classList.toggle('bg-white/55', i !== current);
            });
        }
        document.getElementById('hero-prev')?.addEventListener('click', () => showSlide(current - 1));
        document.getElementById('hero-next')?.addEventListener('click', () => showSlide(current + 1));
        dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));
        if (slides.length > 1) {
            setInterval(() => showSlide(current + 1), 5000);
        }
    }

    const mapEl = document.getElementById('home-geotag-map');
    if (mapEl && typeof L !== 'undefined') {
        const lat = {{ (float) ($siteSettings['latitude'] ?? -4.1639) }};
        const lng = {{ (float) ($siteSettings['longitude'] ?? 104.6821) }};
        const zoom = {{ (int) ($siteSettings['map_zoom'] ?? 14) }};
        const map = L.map(mapEl, { scrollWheelZoom: false }).setView([lat, lng], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map)
            .bindPopup(`<strong>{{ e($siteSettings['geotag_label'] ?? 'Kantor Desa Rejosari') }}</strong><br>{{ e($siteSettings['district_name'] ?? 'Kec. Belitang Jaya') }}, OKU Timur<br><small>GPS: ${lat}, ${lng}</small>`)
            .openPopup();
    }
});
</script>
@endpush
