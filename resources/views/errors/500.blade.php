@extends('frontend.layouts.app')

@section('title', '500 Gangguan Server — ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@section('content')
<div class="max-w-3xl mx-auto px-4 py-20 text-center space-y-5">
    <span class="inline-block px-4 py-1.5 rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-black uppercase tracking-widest">
        Error 500
    </span>
    <h1 class="text-4xl sm:text-5xl font-black text-gray-900 tracking-tight">Terjadi Gangguan Sistem</h1>
    <p class="text-sm text-gray-600 max-w-md mx-auto leading-relaxed">
        Mohon maaf, server kami mengalami kendala sementara saat memproses permintaan Anda. Silakan coba kembali beberapa saat lagi.
    </p>
    <div class="flex justify-center gap-3 pt-2">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-sm transition-all">
            &larr; Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
