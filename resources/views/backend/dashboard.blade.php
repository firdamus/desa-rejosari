@extends('backend.layouts.app')

@section('title', 'Dashboard Admin — Portal Desa Rejosari')
@section('heading', 'Dashboard Ringkasan')

@section('content')
{{-- Ringkasan Operasional Portal --}}
<div class="bg-gradient-to-r from-[#144722] via-[#1a5c2a] to-emerald-800 rounded-2xl p-6 text-white shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-5">
    <div class="flex items-start gap-4">
        <div class="hidden sm:flex h-12 w-12 rounded-2xl bg-white/15 border border-white/20 items-center justify-center shrink-0 mt-0.5">
            <svg class="h-6 w-6 text-amber-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
            </svg>
        </div>
        <div class="space-y-1">
            <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300">Ringkasan Operasional Portal</span>
            <h2 class="text-xl font-black tracking-tight">Selamat Datang, {{ auth()->user()?->name }}</h2>
            <p class="text-xs text-emerald-100/90 max-w-2xl leading-relaxed">
                Kelola publikasi berita, data monografi, agenda kegiatan, dokumentasi galeri, serta layanan UMKM Desa Rejosari secara terpusat dan terintegrasi.
            </p>
        </div>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
        <a href="{{ route('admin.berita.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-gray-950 font-bold rounded-xl text-xs shadow-sm transition-all">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487 18.55 2.8a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
            </svg>
            <span>Tulis Berita Baru</span>
        </a>
        <a href="{{ route('admin.monografi.edit') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold rounded-xl text-xs transition-all">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
            </svg>
            <span>Perbarui Monografi</span>
        </a>
    </div>
</div>

{{-- Kartu Ringkasan Statistik --}}
@php
    $summaryCards = [
        [
            'label' => 'Berita Desa',
            'desc' => 'Artikel terpublikasi',
            'value' => $stats['berita'],
            'url' => route('admin.berita.index'),
            'bg' => 'bg-emerald-50 text-[#1a5c2a] group-hover:bg-[#1a5c2a] group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />',
        ],
        [
            'label' => 'Info Terkini',
            'desc' => 'Banner pengumuman',
            'value' => $stats['banners'],
            'url' => route('admin.banners.index'),
            'bg' => 'bg-amber-50 text-amber-700 group-hover:bg-amber-500 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />',
        ],
        [
            'label' => 'Perangkat Desa',
            'desc' => 'Aparatur aktif',
            'value' => $stats['pejabat'],
            'url' => route('admin.pejabat.index'),
            'bg' => 'bg-blue-50 text-blue-700 group-hover:bg-blue-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />',
        ],
        [
            'label' => 'Agenda Kegiatan',
            'desc' => 'Jadwal terjadwal',
            'value' => $stats['kegiatan'],
            'url' => route('admin.kegiatan.index'),
            'bg' => 'bg-indigo-50 text-indigo-700 group-hover:bg-indigo-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />',
        ],
        [
            'label' => 'Foto Galeri',
            'desc' => 'Arsip dokumentasi',
            'value' => $stats['galeri'],
            'url' => route('admin.galeri.index'),
            'bg' => 'bg-teal-50 text-teal-700 group-hover:bg-teal-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />',
        ],
        [
            'label' => 'Pelapak UMKM',
            'desc' => 'Mitra usaha warga',
            'value' => $stats['pelapak'],
            'url' => route('admin.pelapak.index'),
            'bg' => 'bg-orange-50 text-orange-700 group-hover:bg-orange-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />',
        ],
        [
            'label' => 'Produk Lapak',
            'desc' => 'Katalog aktif UMKM',
            'value' => $stats['products'],
            'url' => route('admin.produk.index'),
            'bg' => 'bg-emerald-50 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />',
        ],
        [
            'label' => 'Saran Warga',
            'desc' => 'Aspirasi & aduan',
            'value' => $stats['saran'],
            'url' => route('admin.saran.index'),
            'bg' => 'bg-rose-50 text-rose-700 group-hover:bg-rose-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />',
        ],
        [
            'label' => 'Newsletter',
            'desc' => 'Pelanggan terdaftar',
            'value' => $stats['newsletter'],
            'url' => route('admin.newsletter.index'),
            'bg' => 'bg-sky-50 text-sky-700 group-hover:bg-sky-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />',
        ],
        [
            'label' => 'Total Pembaca',
            'desc' => 'Akumulasi kunjungan',
            'value' => number_format($stats['total_views'], 0, ',', '.'),
            'url' => route('admin.berita.index'),
            'bg' => 'bg-purple-50 text-purple-700 group-hover:bg-purple-600 group-hover:text-white',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
        ],
    ];
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
    @foreach($summaryCards as $card)
        <a href="{{ $card['url'] }}" class="group bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xxs hover:shadow-md hover:border-emerald-200 hover:-translate-y-0.5 transition-all flex flex-col justify-between gap-3">
            <div class="flex items-start justify-between gap-2">
                <div class="h-10 w-10 rounded-xl flex items-center justify-center transition-colors {{ $card['bg'] }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        {!! $card['icon'] !!}
                    </svg>
                </div>
                <svg class="h-4 w-4 text-gray-300 group-hover:text-[#1a5c2a] group-hover:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </div>
            <div>
                <div class="text-2xl font-black text-emerald-950 tracking-tight leading-none">{{ $card['value'] }}</div>
                <div class="text-xs text-gray-700 font-bold mt-1.5 group-hover:text-[#1a5c2a] transition-colors">{{ $card['label'] }}</div>
                <div class="text-[11px] text-gray-400 mt-0.5">{{ $card['desc'] }}</div>
            </div>
        </a>
    @endforeach
</div>

{{-- Panel Aktivitas Terbaru --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Publikasi Berita Terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xxs p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-xl bg-emerald-50 text-[#1a5c2a] flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-sm">Publikasi Berita Terbaru</h2>
                    <p class="text-[11px] text-gray-400">Daftar artikel berita terakhir yang diterbitkan</p>
                </div>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1a5c2a] hover:underline">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah</span>
            </a>
        </div>
        <div class="divide-y divide-gray-100">
            @foreach($recentBeritas as $b)
                <div class="py-3 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-gray-800 truncate">{{ $b->title }}</p>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-gray-400 mt-1">
                            <span class="inline-flex items-center gap-1 text-emerald-700 font-semibold">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /></svg>
                                {{ $b->category }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25" /></svg>
                                {{ $b->published_date }}
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                                {{ $b->views }} dibaca
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('admin.berita.edit', $b) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg shrink-0 transition-colors">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Z" /></svg>
                        <span>Edit</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Aspirasi & Aduan Terbaru --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xxs p-5 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
            <div class="flex items-center gap-3">
                <div class="h-9 w-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-sm">Aspirasi &amp; Aduan Terbaru</h2>
                    <p class="text-[11px] text-gray-400">Masukan warga yang masuk melalui portal publik</p>
                </div>
            </div>
            <a href="{{ route('admin.saran.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1a5c2a] hover:underline">
                <span>Lihat Semua</span>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            </a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentSarans as $s)
                <div class="py-3 space-y-1.5">
                    <div class="flex justify-between items-center text-[11px] gap-2">
                        <span class="inline-flex items-center gap-1.5 font-bold text-emerald-800 truncate">
                            <svg class="h-3.5 w-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                            <span>{{ $s->category }} &bull; {{ $s->email }}</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-gray-600 font-semibold text-[10px] shrink-0">{{ $s->status }}</span>
                    </div>
                    <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed">"{{ $s->message }}"</p>
                </div>
            @empty
                <p class="text-xs text-gray-400 py-6 text-center">Belum ada aspirasi masuk.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
