@extends('frontend.layouts.app')

@section('title', 'Tentang Desa — Portal ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@if($sub === 'profil-sejarah')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush
@endif

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="space-y-12 pb-16" id="tentang-desa-container">
        {{-- Cover --}}
        <section class="relative h-64 sm:h-80 lg:h-96 rounded-2xl overflow-hidden shadow-lg" id="about-cover">
            <img src="{{ asset('images/foto-bersama-perangkat-desa.jpg') }}" alt="Perangkat {{ $siteSettings['village_name'] }}" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/45 to-transparent"></div>
            <div class="absolute bottom-0 inset-x-0 p-5 sm:p-8 lg:p-10 space-y-2 sm:space-y-3 text-white">
                <span class="px-2.5 py-1 bg-emerald-600/95 text-white text-[10px] font-bold rounded-lg uppercase tracking-wider inline-block">
                    {{ strtoupper($siteSettings['tagline'] ?? 'BERSATU UNTUK SATU TUJUAN') }}
                </span>
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black tracking-tight leading-tight">
                    Mengenal Lebih Dekat {{ $siteSettings['village_name'] }}
                </h1>
                <p class="text-emerald-100 text-xs sm:text-sm lg:text-base max-w-2xl leading-relaxed line-clamp-3 sm:line-clamp-none">
                    {{ $siteSettings['district_name'] }}, {{ $siteSettings['regency_name'] }}, Provinsi {{ $siteSettings['province_name'] }} &mdash; mewujudkan pelayanan publik transparan, agraris produktif, dan desa digital berkelanjutan.
                </p>
            </div>
        </section>

        {{-- Sub-tab Pills --}}
        <div class="flex flex-nowrap sm:flex-wrap overflow-x-auto touch-scroll gap-2 pb-1">
            @foreach([
                'profil-sejarah' => 'Profil & Sejarah',
                'pemerintahan' => 'Pemerintahan',
                'kegiatan' => 'Kegiatan',
                'galeri' => 'Galeri',
                'saran' => 'Saran & Pengaduan',
            ] as $key => $label)
                <a href="{{ route('tentang.index', $key) }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-bold border whitespace-nowrap shrink-0 transition-all {{ $sub === $key ? 'bg-[#1a5c2a] text-white border-[#1a5c2a] shadow-sm' : 'bg-white text-gray-600 border-slate-300 hover:border-[#1a5c2a] hover:text-[#1a5c2a]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- PROFIL & SEJARAH --}}
        @if($sub === 'profil-sejarah')
            @php
                $historyParagraphs = array_filter(array_map('trim', preg_split('/\R\R+/', $siteSettings['history_text'] ?? '')));
                $missionItems = array_values(array_filter(array_map('trim', preg_split('/\R+/', $siteSettings['missions'] ?? ''))));
            @endphp
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-10">
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                        <h3 class="font-extrabold text-emerald-950 text-xl tracking-tight border-b border-gray-100 pb-3">Asal Usul &amp; Sejarah Desa</h3>
                        <div class="space-y-4 text-gray-700 text-sm sm:text-base leading-relaxed">
                            @foreach($historyParagraphs as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-emerald-950 text-white p-6 sm:p-8 rounded-2xl shadow-inner space-y-6">
                        <h3 class="font-extrabold text-white text-xl tracking-tight border-b border-emerald-800 pb-3">Visi, Misi &amp; Rencana Pembangunan</h3>
                        <div class="space-y-4">
                            <div class="space-y-1 bg-emerald-900/45 p-4 rounded-xl border border-emerald-800">
                                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Visi Utama Pembangunan</span>
                                <p class="text-sm font-bold sm:text-base text-white">"{{ $siteSettings['vision'] }}"</p>
                            </div>
                            <div class="space-y-3 pt-2">
                                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Misi Kerja Unggulan</span>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100">
                                    @foreach($missionItems as $i => $misi)
                                        <li class="flex items-start">
                                            <span class="h-5 w-5 rounded-full bg-emerald-800 text-emerald-300 font-extrabold text-xs flex items-center justify-center mr-2.5 shrink-0">{{ $i + 1 }}</span>
                                            <span>{{ $misi }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-5">
                        <h3 class="font-extrabold text-emerald-950 text-base tracking-tight border-b border-gray-100 pb-3">Informasi Geografis &amp; Geotagging</h3>
                        <div class="space-y-4 text-xs sm:text-sm text-gray-700">
                            <p class="leading-relaxed">
                                {{ $siteSettings['village_name'] }} terletak di <strong>{{ $siteSettings['district_name'] }}, {{ $siteSettings['regency_name'] }}, Provinsi {{ $siteSettings['province_name'] }}</strong> pada titik geotagging <span class="font-mono font-bold text-emerald-900">{{ $siteSettings['latitude'] }} LS, {{ $siteSettings['longitude'] }} BT</span> dengan ketinggian sekitar <strong>{{ $siteSettings['elevation'] }}</strong>.
                            </p>

                            <div id="profil-geotag-map" class="w-full h-48 rounded-xl overflow-hidden border border-gray-200 z-10 relative"></div>

                            <div class="flex items-center justify-between text-[11px] bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2">
                                <span class="font-mono font-bold text-emerald-900">{{ $siteSettings['latitude'] }}, {{ $siteSettings['longitude'] }}</span>
                                <a href="https://www.google.com/maps?q={{ $siteSettings['latitude'] }},{{ $siteSettings['longitude'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-[#1a5c2a] hover:underline">
                                    Google Maps &rarr;
                                </a>
                            </div>

                            <div class="space-y-2 border-t border-gray-100 pt-3 text-xs">
                                <div class="flex justify-between py-1 border-b border-gray-50">
                                    <span class="font-semibold text-gray-500">Kode Wilayah</span>
                                    <span class="font-mono font-bold text-gray-900">{{ $siteSettings['kemendagri_code'] }}</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-gray-50">
                                    <span class="font-semibold text-gray-500">Kode Pos</span>
                                    <span class="font-mono font-bold text-gray-900">{{ $siteSettings['postal_code'] }}</span>
                                </div>
                            </div>

                            <div class="space-y-3 border-t border-gray-100 pt-3">
                                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Batas Wilayah Administrasi</span>
                                <div class="space-y-2 text-xs">
                                    @foreach([
                                        'Utara' => $siteSettings['border_north'],
                                        'Timur' => $siteSettings['border_east'],
                                        'Selatan' => $siteSettings['border_south'],
                                        'Barat' => $siteSettings['border_west'],
                                    ] as $arah => $nama)
                                        <div class="flex justify-between py-1 border-b border-gray-50">
                                            <span class="font-semibold text-gray-500">{{ $arah }}</span>
                                            <span class="font-bold text-gray-950">{{ $nama }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- PEMERINTAHAN / PEJABAT --}}
        @if($sub === 'pemerintahan')
            @php
                $pimpinan = $pejabats->where('type', 'Pimpinan')->values();
                $kades = $pimpinan->first(fn ($p) => stripos($p->position, 'Kepala Desa') !== false) ?? $pimpinan->first();
                $sekdes = $pimpinan->first(fn ($p) => $kades && $p->id !== $kades->id);
                $kasiKaur = $pejabats->where('type', 'Kasi / Kaur')->values();
                $kadusList = $pejabats->where('type', 'Kepala Dusun')->values();
                $stafList = $pejabats->where('type', 'Staf')->values();
            @endphp
            <div class="space-y-10" id="pejabat-desa-segment">
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
                    <div>
                        <h3 class="font-extrabold text-emerald-950 text-xl tracking-tight text-center">Bagan Struktur Organisasi Pemerintah {{ $siteSettings['village_name'] }}</h3>
                        <p class="text-center text-xs text-gray-400 mt-0.5">Tersinkronisasi otomatis dengan data Perangkat Desa dari panel administrasi</p>
                    </div>
                    @if($pejabats->isEmpty())
                        <div class="text-center py-8 text-xs text-gray-400">Belum ada data perangkat desa terdaftar.</div>
                    @else
                        <div class="flex flex-col items-center space-y-0 pt-4 w-full">
                            @if($kades)
                                <a href="{{ route('pejabat.show', $kades->slug) }}" class="bg-[#1a5c2a] hover:bg-[#134520] text-white rounded-xl shadow-md px-6 py-3 text-center border border-emerald-500 min-w-[230px] transition-all">
                                    <span class="text-[9px] font-extrabold text-emerald-200 uppercase tracking-wider block">{{ $kades->position }}</span>
                                    <span class="block font-bold text-sm mt-0.5">{{ $kades->name }}</span>
                                </a>
                            @endif

                            @if($sekdes)
                                <div class="h-6 w-0.5 bg-gray-300"></div>
                                <a href="{{ route('pejabat.show', $sekdes->slug) }}" class="bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl shadow-md px-6 py-3 text-center border border-emerald-600 min-w-[230px] transition-all">
                                    <span class="text-[9px] font-extrabold text-emerald-200 uppercase tracking-wider block">{{ $sekdes->position }}</span>
                                    <span class="block font-bold text-sm mt-0.5">{{ $sekdes->name }}</span>
                                </a>
                            @endif

                            @if($kasiKaur->isNotEmpty())
                                <div class="h-6 w-0.5 bg-gray-300"></div>
                                <div class="w-full max-w-2xl">
                                    <p class="text-center text-[9px] font-extrabold text-indigo-700 uppercase tracking-wider mb-3 bg-indigo-50 border border-indigo-200 rounded-lg py-1.5">Kepala Urusan &amp; Seksi (Kasi / Kaur)</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-{{ min(4, max(2, $kasiKaur->count())) }} gap-3">
                                        @foreach($kasiKaur as $kk)
                                            <a href="{{ route('pejabat.show', $kk->slug) }}" class="border bg-indigo-50 hover:bg-indigo-100 border-indigo-200 text-indigo-900 text-xs rounded-xl px-3 py-2.5 text-center shadow-sm transition-all">
                                                <span class="text-[9px] font-extrabold block mb-0.5 uppercase tracking-wider opacity-75 line-clamp-1">{{ $kk->position }}</span>
                                                <span class="font-bold text-xs block">{{ $kk->name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($kadusList->isNotEmpty())
                                <div class="h-6 w-0.5 bg-gray-300 mt-2"></div>
                                <div class="w-full max-w-5xl">
                                    <p class="text-center text-[9px] font-extrabold text-amber-700 uppercase tracking-wider mb-3 bg-amber-50 border border-amber-200 rounded-lg py-1.5">Kepala Dusun (Kadus)</p>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
                                        @foreach($kadusList as $kd)
                                            <a href="{{ route('pejabat.show', $kd->slug) }}" class="bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-xl px-2.5 py-2.5 text-center shadow-sm transition-all">
                                                <span class="font-bold text-[11px] text-amber-900 block line-clamp-1">{{ $kd->name }}</span>
                                                <span class="text-[9px] text-amber-700 block mt-0.5 line-clamp-1">{{ $kd->position }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($stafList->isNotEmpty())
                                <div class="h-6 w-0.5 bg-gray-300 mt-2"></div>
                                <div class="w-full max-w-4xl">
                                    <p class="text-center text-[9px] font-extrabold text-gray-600 uppercase tracking-wider mb-3 bg-gray-100 border border-gray-200 rounded-lg py-1.5">Staf Sekretariat Desa</p>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                        @foreach($stafList as $st)
                                            <a href="{{ route('pejabat.show', $st->slug) }}" class="bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-center shadow-xs transition-all">
                                                <span class="font-bold text-[11px] text-gray-900 block">{{ $st->name }}</span>
                                                <span class="text-[9px] text-gray-500 block">{{ $st->position }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="space-y-6" id="pejabat-aktif-list">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Daftar Pejabat Desa Aktif</h4>
                        <span class="text-xs text-gray-400">Klik foto untuk detail profil lengkap</span>
                    </div>

                    @if($pejabats->isEmpty())
                        <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-500 text-sm">
                            Belum ada data pejabat desa yang terdaftar.
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
                            @foreach($pejabats as $pejabat)
                                @php
                                    $badgeColor = match($pejabat->type) {
                                        'Pimpinan' => 'bg-[#1a5c2a]',
                                        'Kasi / Kaur' => 'bg-indigo-600',
                                        'Kepala Dusun' => 'bg-amber-500',
                                        default => 'bg-gray-500',
                                    };
                                @endphp
                                <a href="{{ route('pejabat.show', $pejabat->slug) }}"
                                   class="group bg-white rounded-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 block">
                                    <div class="h-52 bg-gray-100 relative overflow-hidden">
                                        <img src="{{ $pejabat->image }}" alt="{{ $pejabat->name }}" class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110" />
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        <div class="absolute top-2 left-2">
                                            <span class="px-2 py-0.5 font-extrabold text-[9px] uppercase tracking-wider rounded-md text-white {{ $badgeColor }}">{{ $pejabat->type }}</span>
                                        </div>
                                        <div class="absolute bottom-0 left-0 right-0 p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            <span class="text-[10px] text-white font-semibold bg-[#1a5c2a]/80 px-2 py-1 rounded-md">Lihat Profil &rarr;</span>
                                        </div>
                                    </div>
                                    <div class="p-3.5 space-y-0.5">
                                        <h5 class="font-extrabold text-gray-950 text-xs group-hover:text-[#1a5c2a] transition-colors line-clamp-1">{{ $pejabat->name }}</h5>
                                        <p class="text-[10px] font-semibold text-gray-400 line-clamp-2 leading-snug">{{ $pejabat->position }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- KEGIATAN --}}
        @if($sub === 'kegiatan')
            <div class="space-y-6" id="kegiatan-desa-segment">
                <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Jadwal &amp; Agenda Desa Terjadwal</h4>
                @if($kegiatans->isEmpty())
                    <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-500 text-sm">
                        Belum ada jadwal agenda kegiatan desa.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($kegiatans as $keg)
                            @php
                                $statusClass = match($keg->status) {
                                    'Akan Datang' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                    'Sedang Berlangsung' => 'bg-orange-50 text-orange-700 border border-orange-100',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 sm:p-6 lg:grid lg:grid-cols-12 lg:gap-6 items-start">
                                <div class="lg:col-span-3 space-y-2.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusClass }}">{{ $keg->status }}</span>
                                    <div class="space-y-0.5">
                                        <span class="block font-extrabold text-emerald-950 text-base">{{ $keg->date }}</span>
                                        <span class="block text-xs text-gray-400 font-medium">{{ $keg->time }}</span>
                                    </div>
                                </div>
                                <div class="lg:col-span-9 mt-4 lg:mt-0 space-y-3">
                                    <h5 class="font-extrabold text-gray-950 text-base leading-tight">{{ $keg->title }}</h5>
                                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">{{ $keg->description }}</p>
                                    <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-gray-400 pt-1 font-medium">
                                        <span><strong>Tempat:</strong> {{ $keg->location }}</span>
                                        <span><strong>Penyelenggara:</strong> {{ $keg->organizer }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($kegiatans->hasPages())
                        <div class="pt-2">{{ $kegiatans->links() }}</div>
                    @endif
                @endif
            </div>
        @endif

        {{-- GALERI + LIGHTBOX --}}
        @if($sub === 'galeri')
            <div class="space-y-6" id="galeri-desa-segment">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Galeri &amp; Dokumentasi Kegiatan</h4>
                    <div class="flex flex-wrap gap-1 bg-gray-50 border border-gray-100 p-1 rounded-xl">
                        @foreach(['All', 'Fasilitas', 'Pariwisata', 'Kegiatan', 'UMKM', 'Budaya', 'Kesehatan'] as $filt)
                            <a href="{{ route('tentang.index', ['sub' => 'galeri', 'kategori' => $filt]) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $galleryFilter === $filt ? 'bg-[#1a5c2a] text-white shadow-sm' : 'text-gray-500 hover:text-[#1a5c2a] hover:bg-white/60' }}">
                                {{ $filt === 'All' ? 'Semua' : $filt }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if($galeris->isEmpty())
                    <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-500 text-sm">
                        Belum ada foto pada kategori ini.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($galeris as $item)
                            <div class="group relative bg-white border border-gray-100 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md flex flex-col">
                                <div class="h-60 overflow-hidden relative bg-gray-100">
                                    <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                    <button type="button"
                                            data-lightbox-src="{{ $item->image }}"
                                            data-lightbox-title="{{ $item->title }}"
                                            data-lightbox-desc="{{ $item->description }}"
                                            class="absolute top-3 right-3 px-2.5 py-1 bg-black/60 hover:bg-black/80 text-white text-[10px] font-bold rounded-lg cursor-pointer">
                                        Perbesar
                                    </button>
                                </div>
                                <a href="{{ route('galeri.show', $item->slug) }}" class="p-4 space-y-1.5 bg-gray-50/50 flex-1 block">
                                    <div class="flex justify-between items-center">
                                        <span class="font-extrabold text-xs text-gray-800 group-hover:text-[#1a5c2a] line-clamp-1">{{ $item->title }}</span>
                                        <span class="text-[10px] text-gray-400 font-bold shrink-0 ml-2">{{ $item->date }}</span>
                                    </div>
                                    @if($item->description)
                                        <p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed">{{ $item->description }}</p>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                    @if($galeris->hasPages())
                        <div class="pt-2">{{ $galeris->links() }}</div>
                    @endif
                @endif
            </div>

            {{-- Lightbox Modal --}}
            <div id="gallery-lightbox" class="hidden fixed inset-0 z-50 bg-black/85 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl">
                    <button type="button" id="lightbox-close" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-black/70 text-white font-bold text-lg flex items-center justify-center cursor-pointer">&times;</button>
                    <img id="lightbox-img" src="" alt="" class="w-full max-h-[72vh] object-contain bg-gray-950" />
                    <div class="p-5 space-y-1">
                        <h5 id="lightbox-title" class="font-extrabold text-gray-900 text-base"></h5>
                        <p id="lightbox-desc" class="text-xs text-gray-600 leading-relaxed"></p>
                    </div>
                </div>
            </div>
        @endif

        {{-- SARAN & PENGADUAN --}}
        @if($sub === 'saran')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" id="saran-masukan-segment">
                <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6 h-fit">
                    <div class="space-y-1">
                        <h4 class="font-extrabold text-emerald-950 text-lg tracking-tight">Kanal Aspirasi &amp; Pengaduan Warga</h4>
                        <p class="text-xs text-gray-500">Sampaikan kritik, saran pengabdian, maupun aduan demi kebaikan {{ $siteSettings['village_name'] }}.</p>
                    </div>

                    @if(session('saran_success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 p-4 rounded-xl text-xs leading-relaxed font-semibold">
                            {{ session('saran_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl text-xs space-y-1">
                            @foreach($errors->all() as $err)
                                <div>&bull; {{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('saran.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-name">Nama (Opsional)</label>
                            <input id="feedback-name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                                   class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all" />
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-email">Alamat Email (Dirahasiakan)</label>
                            <input id="feedback-email" name="email" type="email" required value="{{ old('email') }}" placeholder="Contoh: warga@mail.com"
                                   class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all" />
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-category">Klasifikasi</label>
                            <select id="feedback-category" name="category"
                                    class="w-full px-4 py-3 bg-white border border-emerald-100 rounded-xl text-gray-700 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="Saran" @selected(old('category') === 'Saran')>Saran Umum Pembangunan</option>
                                <option value="Aspirasi" @selected(old('category') === 'Aspirasi')>Aspirasi Warga / Opini</option>
                                <option value="Kritik" @selected(old('category') === 'Kritik')>Kritik Tata Kelola Pelayanan</option>
                                <option value="Aduan" @selected(old('category') === 'Aduan')>Aduan Masalah / Kerusakan Infrastruktur</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-message">Isi Pesan</label>
                            <textarea id="feedback-message" name="message" rows="4" required placeholder="Tuliskan keluhan atau ide pembangunan Anda..."
                                      class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full flex items-center justify-center space-x-2 px-5 py-3.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl text-xs sm:text-sm shadow-md transition-all cursor-pointer">
                            <span>Kirim Saran Pengaduan</span>
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-7 space-y-5">
                    <h4 class="font-bold text-emerald-950 text-base">Daftar Aspirasi Warga &amp; Tindak Lanjut Pemdes</h4>
                    @if($sarans->isEmpty())
                        <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-500 text-sm">
                            Belum ada saran atau aspirasi yang masuk. Jadilah yang pertama menyampaikan masukan!
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($sarans as $feedback)
                                @php
                                    $catClass = match($feedback->category) {
                                        'Aduan' => 'bg-red-50 text-red-700 border border-red-100',
                                        'Kritik' => 'bg-orange-50 text-orange-700 border border-orange-100',
                                        default => 'bg-emerald-50 text-emerald-800 border border-emerald-100',
                                    };
                                    $statusClass = match($feedback->status) {
                                        'Selesai' => 'bg-emerald-600 text-white',
                                        'Diproses' => 'bg-blue-600 text-white',
                                        default => 'bg-amber-400 text-gray-950',
                                    };
                                @endphp
                                <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-3">
                                    <div class="flex flex-wrap justify-between items-center gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md {{ $catClass }}">{{ $feedback->category }}</span>
                                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md {{ $statusClass }}">{{ $feedback->status }}</span>
                                            <span class="text-xs font-bold text-gray-900">{{ $feedback->name ?: 'Warga Desa' }}</span>
                                        </div>
                                        <span class="text-[11px] text-gray-400 font-medium">{{ $feedback->submitted_date ?? $feedback->created_at?->format('d M Y') }}</span>
                                    </div>
                                    <p class="text-gray-700 text-xs sm:text-sm bg-gray-50 p-3.5 rounded-lg leading-relaxed italic border-l-2 border-emerald-500">
                                        "{{ $feedback->message }}"
                                    </p>
                                    @if($feedback->response)
                                        <div class="bg-emerald-50/80 border border-emerald-100 rounded-xl p-3.5 text-xs space-y-1">
                                            <span class="block text-[10px] font-extrabold uppercase tracking-wider text-[#1a5c2a]">Tanggapan Resmi Pemerintah {{ $siteSettings['village_name'] }}</span>
                                            <p class="text-emerald-950 leading-relaxed">{{ $feedback->response }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if($sarans->hasPages())
                            <div class="pt-2">{{ $sarans->links() }}</div>
                        @endif
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($sub === 'profil-sejarah')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mapEl = document.getElementById('profil-geotag-map');
    if (mapEl && typeof L !== 'undefined') {
        const lat = {{ (float) ($siteSettings['latitude'] ?? -4.1639) }};
        const lng = {{ (float) ($siteSettings['longitude'] ?? 104.6821) }};
        const zoom = {{ (int) ($siteSettings['map_zoom'] ?? 14) }};
        const map = L.map(mapEl, { scrollWheelZoom: false }).setView([lat, lng], zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OSM'
        }).addTo(map);
        L.marker([lat, lng]).addTo(map).bindPopup('<strong>{{ e($siteSettings['geotag_label']) }}</strong>');
    }
});
</script>
@endif
@if($sub === 'galeri')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('gallery-lightbox');
    const img = document.getElementById('lightbox-img');
    const title = document.getElementById('lightbox-title');
    const desc = document.getElementById('lightbox-desc');
    const closeBtn = document.getElementById('lightbox-close');

    document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
            img.src = btn.getAttribute('data-lightbox-src') || '';
            title.textContent = btn.getAttribute('data-lightbox-title') || '';
            desc.textContent = btn.getAttribute('data-lightbox-desc') || '';
            modal.classList.remove('hidden');
        });
    });

    closeBtn?.addEventListener('click', () => modal.classList.add('hidden'));
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.add('hidden');
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') modal?.classList.add('hidden');
    });
});
</script>
@endif
@endpush
