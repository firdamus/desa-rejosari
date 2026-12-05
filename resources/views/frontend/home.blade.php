@extends('frontend.layouts.app')

@section('title', 'Beranda — Portal Resmi Desa Rejosari')

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="space-y-12 pb-16" id="home-section-container">

        {{-- HERO: MAIN CONTENT SHOWCASE --}}
        <section class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-white via-emerald-50/45 to-amber-50/30 border border-emerald-100/90 shadow-sm" id="hero-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 items-stretch min-h-[460px] lg:min-h-[540px]">
                {{-- Left Institutional Overview --}}
                <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col items-start justify-center space-y-6 scroll-reveal-left">
                    <div class="inline-flex items-center gap-2 bg-white border border-emerald-200/80 px-3.5 py-1.5 rounded-full shadow-xxs">
                        <span class="w-2 h-2 rounded-full bg-[#1a5c2a] inline-block animate-pulse"></span>
                        <p class="text-[#1a5c2a] text-xs font-bold tracking-wide uppercase">Pemerintah Desa Rejosari &bull; Kec. Belitang Jaya</p>
                    </div>

                    <div class="space-y-3">
                        <h1 class="text-3xl sm:text-5xl font-black text-gray-950 leading-[1.12] tracking-tight">
                            Portal Informasi &amp; Layanan
                            <span class="text-[#1a5c2a] block mt-1">Desa Rejosari</span>
                        </h1>
                        <p class="text-gray-600 text-sm sm:text-[15px] leading-relaxed max-w-xl">
                            Mewujudkan tata kelola pemerintahan desa yang transparan, akuntabel, dan responsif berbasis pelayanan digital guna mendorong kemandirian ekonomi, pelestarian budaya, serta kesejahteraan masyarakat Desa Rejosari secara berkelanjutan.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('tentang.index', 'profil-sejarah') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all text-sm">
                            <span>Profil Desa</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('lapak.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-emerald-200 text-[#1a5c2a] hover:border-[#1a5c2a] hover:bg-emerald-50 font-semibold rounded-xl shadow-xxs transition-all text-sm">
                            <span>Jelajahi Lapak UMKM</span>
                        </a>
                    </div>

                    {{-- Key Value Highlights --}}
                    <div class="grid grid-cols-3 gap-3 w-full pt-4 border-t border-emerald-900/10">
                        <div>
                            <span class="block text-xs font-extrabold text-[#1a5c2a]">Transparan</span>
                            <span class="block text-[11px] text-gray-500 mt-0.5">Data &amp; publikasi resmi</span>
                        </div>
                        <div>
                            <span class="block text-xs font-extrabold text-[#1a5c2a]">Terintegrasi</span>
                            <span class="block text-[11px] text-gray-500 mt-0.5">Akses informasi publik</span>
                        </div>
                        <div>
                            <span class="block text-xs font-extrabold text-[#1a5c2a]">Inklusif</span>
                            <span class="block text-[11px] text-gray-500 mt-0.5">Dukung UMKM warga</span>
                        </div>
                    </div>
                </div>

                {{-- Right: Hero Visual Slider --}}
                <div class="lg:col-span-6 relative h-[300px] sm:h-[400px] lg:h-auto lg:min-h-[540px] bg-gray-900 overflow-hidden scroll-reveal-right" id="hero-slider">
                    @foreach($heroSlides as $idx => $slide)
                        <div data-slide="{{ $idx }}" class="hero-slide absolute inset-0 transition-opacity duration-1000 {{ $idx === 0 ? 'opacity-100' : 'opacity-0 pointer-events-none' }}">
                            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-black/30 to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-8 z-10">
                                <span class="inline-block px-3 py-1 bg-amber-400 text-gray-950 text-[10px] font-black tracking-wider uppercase rounded-md mb-2.5 shadow-sm">{{ $slide['tag'] }}</span>
                                <h2 class="text-white font-extrabold text-lg sm:text-xl leading-snug mb-1.5">{{ $slide['title'] }}</h2>
                                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed line-clamp-2 max-w-lg">{{ $slide['subtitle'] }}</p>
                                <a href="{{ $slide['route'] }}" class="mt-4 inline-flex items-center gap-1.5 text-xs text-white bg-white/15 backdrop-blur-xs border border-white/35 px-4 py-2 rounded-lg hover:bg-white/25 transition-all font-semibold">
                                    Baca Selengkapnya &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach

                    <button type="button" id="hero-prev" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-black/55 backdrop-blur-xs text-white rounded-full p-2.5 transition-all cursor-pointer" aria-label="Sebelumnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" id="hero-next" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-black/30 hover:bg-black/55 backdrop-blur-xs text-white rounded-full p-2.5 transition-all cursor-pointer" aria-label="Berikutnya">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <div class="absolute bottom-6 right-6 flex gap-1.5 z-20">
                        @foreach($heroSlides as $idx => $slide)
                            <button type="button" data-slide-dot="{{ $idx }}" class="hero-dot rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-6 h-1.5 bg-amber-400' : 'w-1.5 h-1.5 bg-white/55' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- TENTANG DESA + LAYANAN CEPAT --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 scroll-reveal">
            <div class="lg:col-span-8 bg-white border border-gray-100 rounded-2xl p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row gap-6 items-center">
                <div class="flex-1 space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Profil Singkat Wilayah</span>
                        <h2 class="text-2xl font-black text-gray-900 mt-1 flex items-center gap-2.5">
                            <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block"></span>
                            Tentang Desa Rejosari
                        </h2>
                    </div>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Desa Rejosari merupakan wilayah administratif di Kecamatan Belitang Jaya, Kabupaten Ogan Komering Ulu (OKU) Timur, Provinsi Sumatera Selatan. Didukung potensi agraris yang produktif, pembangunan infrastruktur berkelanjutan, serta semangat gotong royong masyarakat, Pemerintah Desa Rejosari berkomitmen menghadirkan layanan publik yang cepat, terbuka, dan berorientasi pada kesejahteraan warga.
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold border border-emerald-100">Tata Kelola Akuntabel</span>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-semibold border border-emerald-100">Potensi Agraris &amp; Pangan</span>
                        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[11px] font-semibold border border-amber-100">Pemberdayaan UMKM</span>
                    </div>
                    <div class="pt-1">
                        <a href="{{ route('tentang.index', 'profil-sejarah') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs transition-all">
                            Pelajari Profil &amp; Sejarah &rarr;
                        </a>
                    </div>
                </div>
                <div class="w-full sm:w-56 h-48 sm:h-56 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative border border-gray-100">
                    <img src="{{ asset('images/kantor-desa-rejosari-baru.jpg') }}" alt="Kantor Desa Rejosari" class="w-full h-full object-cover" />
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent p-3">
                        <span class="text-[10px] font-bold text-white block">Kantor Pemerintah Desa</span>
                        <span class="text-[10px] text-emerald-200 block">Kec. Belitang Jaya, OKU Timur</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 bg-white border border-gray-100 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Akses Masyarakat</span>
                        <h2 class="text-xl font-black text-gray-900 mt-1 flex items-center gap-2">
                            <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block"></span>
                            Layanan Cepat
                        </h2>
                    </div>
                    @php
                        $layananCepat = [
                            ['label' => 'Surat Pengantar', 'route' => route('tentang.index', 'saran'), 'icon' => 'doc'],
                            ['label' => 'Surat Keterangan', 'route' => route('tentang.index', 'saran'), 'icon' => 'doc'],
                            ['label' => 'Aspirasi Warga', 'route' => route('tentang.index', 'saran'), 'icon' => 'users'],
                            ['label' => 'Lapak UMKM', 'route' => route('lapak.index'), 'icon' => 'shop'],
                            ['label' => 'Berita & Info', 'route' => route('berita.index'), 'icon' => 'megaphone'],
                            ['label' => 'Data Monografi', 'route' => route('monografi.index'), 'icon' => 'info'],
                        ];
                    @endphp
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach($layananCepat as $layanan)
                            <a href="{{ $layanan['route'] }}"
                               class="flex flex-col items-center gap-1.5 p-3 bg-slate-50/70 border border-gray-100 rounded-xl hover:border-emerald-200 hover:bg-emerald-50 hover:-translate-y-0.5 transition-all group">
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
                                <span class="text-[10px] font-semibold text-gray-700 text-center leading-tight">{{ $layanan['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('tentang.index', 'saran') }}"
                   class="w-full py-2.5 border border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                    Sampaikan Aspirasi &amp; Pengaduan &rarr;
                </a>
            </div>
        </section>

        {{-- STATISTIK DESA --}}
        <section class="bg-gradient-to-r from-[#123d1d] via-[#1a5c2a] to-emerald-800 rounded-3xl p-6 sm:p-8 shadow-lg scroll-reveal-scale">
            <div class="text-center mb-6 space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-widest text-amber-300">Ringkasan Data Monografi</span>
                <h3 class="text-white font-black text-xl sm:text-2xl tracking-tight">Desa Rejosari dalam Angka</h3>
                <p class="text-xs text-emerald-100/80">Gambaran umum kependudukan dan pembagian wilayah administratif Desa Rejosari</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4">
                <div class="bg-white/10 backdrop-blur-xs border border-white/10 rounded-2xl p-4 text-center text-white">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight">{{ number_format($kependudukan['totalPopulation'] ?? 4824, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold mt-1">Penduduk</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Jiwa Terdaftar</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/10 rounded-2xl p-4 text-center text-white">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight">{{ number_format($kependudukan['totalKK'] ?? 1248, 0, ',', '.') }}</div>
                    <div class="text-xs font-bold mt-1">Kepala Keluarga</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Kartu Keluarga</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/10 rounded-2xl p-4 text-center text-white">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight">{{ $sarana['areaSize'] ?? '412,5 Ha' }}</div>
                    <div class="text-xs font-bold mt-1">Luas Wilayah</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Administratif</div>
                </div>
                <div class="bg-white/10 backdrop-blur-xs border border-white/10 rounded-2xl p-4 text-center text-white">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight">6</div>
                    <div class="text-xs font-bold mt-1">Dusun</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Wilayah Dusun</div>
                </div>
                <div class="col-span-2 sm:col-span-1 bg-white/10 backdrop-blur-xs border border-white/10 rounded-2xl p-4 text-center text-white">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight">10 / 42</div>
                    <div class="text-xs font-bold mt-1">RW / RT</div>
                    <div class="text-[11px] text-emerald-200/90 font-medium">Satuan Lingkungan</div>
                </div>
            </div>
        </section>

        {{-- BERITA TERBARU + AGENDA DESA --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 scroll-reveal">
            <div class="lg:col-span-8 space-y-5">
                <div class="flex items-end justify-between border-b border-gray-200/70 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Publikasi Resmi</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                            <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block"></span>
                            Berita Terbaru
                        </h2>
                    </div>
                    <a href="{{ route('berita.index') }}" class="text-xs sm:text-sm text-[#1a5c2a] hover:underline font-bold flex items-center gap-1">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($recentBerita as $news)
                        <a href="{{ route('berita.show', $news->slug) }}"
                           class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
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
                                <span class="text-xs font-bold text-[#1a5c2a] flex items-center gap-1 pt-2 border-t border-gray-50 mt-auto">Baca Selengkapnya &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-4 space-y-5">
                <div class="flex items-end justify-between border-b border-gray-200/70 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Jadwal Terkini</span>
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                            <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block"></span>
                            Agenda Desa
                        </h2>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach($agendaItems as $keg)
                        @php
                            $parts = explode(' ', $keg->date);
                            $day = $parts[0] ?? '01';
                            $month = isset($parts[1]) ? substr($parts[1], 0, 3) : 'JAN';
                        @endphp
                        <div class="bg-white border border-gray-100 rounded-2xl p-4 flex gap-4 shadow-xs hover:shadow-md hover:border-emerald-100 transition-all">
                            <div class="flex-shrink-0 w-13 text-center">
                                <div class="bg-gradient-to-b from-[#1a5c2a] to-emerald-800 text-white rounded-xl py-2 shadow-xs">
                                    <span class="block text-lg font-black leading-none">{{ $day }}</span>
                                    <span class="block text-[10px] font-bold uppercase text-amber-300 mt-0.5">{{ $month }}</span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wide text-emerald-700">{{ $keg->status }}</span>
                                <h4 class="font-bold text-gray-900 text-xs leading-snug line-clamp-2 mt-0.5">{{ $keg->title }}</h4>
                                <p class="text-[11px] text-gray-400 mt-1 truncate">{{ $keg->time }} &bull; {{ $keg->location }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('tentang.index', 'kegiatan') }}"
                   class="w-full py-2.5 border border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                    Lihat Semua Agenda &rarr;
                </a>
            </div>
        </section>

        {{-- PETA DESA --}}
        <section class="space-y-5 scroll-reveal">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#1a5c2a]">Lokasi &amp; Geografis</span>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                    <span class="w-1.5 h-6 bg-[#1a5c2a] rounded-full inline-block"></span>
                    Peta Wilayah Desa Rejosari
                </h2>
            </div>
            <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                <div class="w-full h-80 sm:h-96">
                    <iframe
                        title="Peta Desa Rejosari, Kec. Belitang Jaya, Kab. OKU Timur"
                        src="https://maps.google.com/maps?q=Desa+Rejosari,+Kecamatan+Belitang+Jaya,+OKU+Timur,+Sumatera+Selatan&t=&z=14&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="p-4 sm:px-6 bg-emerald-50/80 border-t border-emerald-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 bg-[#1a5c2a] rounded-xl flex-shrink-0 text-white shadow-xs">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs sm:text-sm font-bold text-[#1a5c2a]">Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur</p>
                            <p class="text-[11px] text-gray-600">Provinsi Sumatera Selatan &bull; Pusat Pelayanan Administrasi Pemerintahan Desa</p>
                        </div>
                    </div>
                    <a href="{{ route('monografi.index', 'prasarana') }}" class="text-xs font-bold text-[#1a5c2a] hover:underline shrink-0">
                        Lihat Data Prasarana &rarr;
                    </a>
                </div>
            </div>
        </section>

        {{-- INFO TERKINI (Banners) --}}
        <section class="space-y-5 scroll-reveal">
            <div class="flex items-end justify-between border-b border-gray-200/70 pb-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-amber-600">Sorotan Program &amp; Pembangunan</span>
                    <h2 class="text-xl sm:text-2xl font-black text-gray-900 flex items-center gap-2 mt-0.5">
                        <span class="w-1.5 h-6 bg-amber-400 rounded-full inline-block"></span>
                        Info Terkini
                    </h2>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($banners as $banner)
                    <a href="{{ route('banner.show', $banner->slug) }}"
                       class="group bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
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
                            <span class="text-xs font-bold text-[#1a5c2a] flex items-center gap-1 pt-2 border-t border-gray-50 mt-auto">Baca Selengkapnya &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- NEWSLETTER --}}
        <section class="bg-gradient-to-r from-white via-emerald-50/40 to-white border border-emerald-100 rounded-2xl p-6 sm:p-8 shadow-sm scroll-reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-7 space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 bg-[#1a5c2a] rounded-xl text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#1a5c2a]">Buletin Resmi Desa</span>
                            <h3 class="font-black text-gray-900 text-base sm:text-lg leading-tight">Berlangganan Informasi Publik Desa</h3>
                        </div>
                    </div>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">
                        Dapatkan pembaruan resmi mengenai kebijakan pemerintahan desa, jadwal kegiatan masyarakat, serta perkembangan pembangunan Desa Rejosari langsung melalui surat elektronik Anda.
                    </p>
                </div>
                <form action="{{ route('newsletter.store') }}" method="POST" class="lg:col-span-5 flex flex-col sm:flex-row gap-2.5">
                    @csrf
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="Masukkan alamat email Anda"
                        class="flex-1 px-4 py-3 border border-gray-200 rounded-xl text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#1a5c2a]/30 focus:border-[#1a5c2a] bg-white"
                    />
                    <button type="submit" class="px-5 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs sm:text-sm shadow-xs transition-all whitespace-nowrap cursor-pointer">
                        Berlangganan
                    </button>
                </form>
            </div>
        </section>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    if (!slides.length) return;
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

    setInterval(() => showSlide(current + 1), 5000);
});
</script>
@endpush
