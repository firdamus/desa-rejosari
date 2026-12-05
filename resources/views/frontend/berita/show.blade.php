@extends('frontend.layouts.app')

@section('title', $berita->title . ' — Berita ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', $berita->description)
@section('og_image', $berita->image)
@section('og_type', 'article')

@section('content')
@php
    $hasHtml = (bool) preg_match('/<(p|br|div|ul|ol|li|h[1-6]|strong|em|b|i|u)\b/i', $berita->content);
    $safeHtml = $hasHtml
        ? strip_tags($berita->content, '<p><br><div><ul><ol><li><h3><h4><strong><b><em><i><u>')
        : '';
@endphp
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 pb-16 space-y-6" id="berita-detail-page">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1.5 text-[#1a5c2a] hover:text-[#134520] font-semibold">
            &larr; Berita
        </a>
        <span>/</span>
        <span class="text-gray-400 truncate max-w-xs">{{ $berita->title }}</span>
    </div>

    <div class="relative rounded-2xl overflow-hidden h-64 sm:h-96 bg-gray-200 shadow-md">
        <img src="{{ $berita->image }}" alt="{{ $berita->title }}" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-5 left-6">
            <span class="px-3 py-1 bg-[#1a5c2a] text-white text-xs font-bold rounded-lg uppercase tracking-wider">{{ $berita->category }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <article class="lg:col-span-2 space-y-5">
            <div class="flex flex-wrap gap-3 text-xs text-gray-400 font-medium">
                <span>{{ $berita->author }}</span>
                <span>{{ $berita->published_date }}</span>
                <span>{{ number_format($berita->views, 0, ',', '.') }} dibaca</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">{{ $berita->title }}</h1>
            <div class="h-0.5 bg-emerald-100 w-16 rounded-full"></div>

            <p class="font-semibold text-emerald-900 border-l-4 border-[#1a5c2a] pl-4 bg-emerald-50 py-3 rounded-r-xl text-sm sm:text-base">
                {{ $berita->description }}
            </p>

            <div class="text-sm sm:text-base text-gray-700 leading-relaxed space-y-4 [&_h3]:text-lg [&_h3]:font-extrabold [&_h3]:text-gray-900 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5">
                @if($hasHtml)
                    {!! $safeHtml !!}
                @else
                    @foreach(preg_split('/\R\R+/', $berita->content) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                @endif
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white font-semibold rounded-xl text-sm transition-all">
                    &larr; Kembali ke Berita
                </a>
                <button type="button" onclick="window.copyShareLink(window.location.href, 'Tautan berita berhasil disalin!')"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-sm transition-all cursor-pointer">
                    Bagikan
                </button>
            </div>
        </article>

        <aside class="space-y-6">
            <div class="bg-[#1a5c2a] rounded-xl p-5 text-white space-y-3">
                <h3 class="font-bold text-sm">Detail Berita</h3>
                <div class="space-y-2 text-xs text-emerald-100">
                    <div class="flex justify-between border-b border-white/10 pb-1.5"><span>Penulis</span><span class="font-semibold text-white">{{ $berita->author }}</span></div>
                    <div class="flex justify-between border-b border-white/10 pb-1.5"><span>Tanggal</span><span class="font-semibold text-white">{{ $berita->published_date }}</span></div>
                    <div class="flex justify-between border-b border-white/10 pb-1.5"><span>Kategori</span><span class="font-semibold text-white">{{ $berita->category }}</span></div>
                    <div class="flex justify-between"><span>Dibaca</span><span class="font-semibold text-white">{{ number_format($berita->views, 0, ',', '.') }}x</span></div>
                </div>
            </div>

            <div class="space-y-3">
                <h3 class="font-bold text-gray-900 text-sm border-l-4 border-[#1a5c2a] pl-3">Berita Lainnya</h3>
                <div class="space-y-3">
                    @foreach($otherNews as $n)
                        <a href="{{ route('berita.show', $n->slug) }}" class="flex gap-3 items-start group">
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                <img src="{{ $n->image }}" alt="{{ $n->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] text-[#1a5c2a] font-bold">{{ $n->category }}</span>
                                <p class="text-xs font-semibold text-gray-800 line-clamp-2 leading-snug mt-0.5 group-hover:text-[#1a5c2a] transition-colors">{{ $n->title }}</p>
                                <span class="text-[10px] text-gray-400">{{ $n->published_date }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
