@extends('frontend.layouts.app')

@section('title', $item->title . ' — Galeri Desa Rejosari')

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 pb-16 space-y-6">
    <a href="{{ route('tentang.index', 'galeri') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#1a5c2a] hover:underline">
        &larr; Kembali ke Galeri
    </a>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="w-full max-h-[480px] overflow-hidden bg-gray-100">
            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover" />
        </div>
        <div class="p-6 space-y-4">
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-full">{{ $item->category }}</span>
                <span class="text-xs text-gray-400">{{ $item->date }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900">{{ $item->title }}</h1>
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ $item->description ?? 'Dokumentasi foto ini merupakan bagian dari arsip kegiatan dan fasilitas Desa Rejosari.' }}
            </p>
        </div>
    </div>

    @if($others->isNotEmpty())
        <div class="space-y-4">
            <h4 class="font-bold text-gray-800 text-base border-l-4 border-[#1a5c2a] pl-3">Foto Lainnya</h4>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($others as $g)
                    <a href="{{ route('galeri.show', $g->slug) }}"
                       class="group rounded-xl overflow-hidden border border-gray-100 bg-white shadow-sm hover:shadow-md transition-all block">
                        <div class="h-28 overflow-hidden bg-gray-100">
                            <img src="{{ $g->image }}" alt="{{ $g->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        </div>
                        <div class="p-2">
                            <p class="text-xs font-bold text-gray-800 line-clamp-1 group-hover:text-[#1a5c2a]">{{ $g->title }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $g->date }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
