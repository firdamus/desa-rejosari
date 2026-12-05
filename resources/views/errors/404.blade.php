@extends('frontend.layouts.app')

@section('title', '404 Halaman Tidak Ditemukan — ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@section('content')
<div class="max-w-3xl mx-auto px-4 py-20 text-center space-y-5">
    <span class="inline-block px-4 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#1a5c2a] text-xs font-black uppercase tracking-widest">
        Error 404
    </span>
    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 tracking-tight">Halaman Tidak Ditemukan</h1>
    <p class="text-sm text-gray-600 max-w-md mx-auto leading-relaxed">
        Maaf, halaman atau dokumen yang Anda cari tidak tersedia atau telah dipindahkan di Portal {{ $siteSettings['village_name'] ?? 'Desa Rejosari' }}.
    </p>
    <div class="flex flex-wrap justify-center gap-3 pt-2">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-sm transition-all">
            &larr; Kembali ke Beranda
        </a>
        <a href="{{ route('berita.index') }}" class="px-6 py-3 bg-white border border-gray-200 hover:border-[#1a5c2a] text-gray-700 font-bold rounded-xl text-sm transition-all">
            Lihat Berita Desa
        </a>
    </div>
</div>
@endsection
