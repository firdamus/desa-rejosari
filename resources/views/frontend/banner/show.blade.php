@extends('frontend.layouts.app')

@section('title', $banner->title . ' — Portal ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', $banner->description)
@section('og_image', $banner->image)
@section('og_type', 'article')

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="space-y-8 pb-16" id="banner-detail-page">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[#1a5c2a] hover:text-[#134520] font-semibold transition-colors">
                &larr; Beranda
            </a>
            <span>/</span>
            <span class="text-gray-400 truncate max-w-xs">{{ $banner->title }}</span>
        </div>

        <div class="relative rounded-2xl overflow-hidden h-64 sm:h-96 bg-gray-200 shadow-md">
            <img src="{{ $banner->image }}" alt="{{ $banner->title }}" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
            <div class="absolute bottom-5 left-6">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#1a5c2a] text-white text-xs font-bold rounded-lg uppercase tracking-wider">
                    {{ $banner->tag }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <article class="lg:col-span-2 space-y-5">
                <div class="flex items-center gap-3 text-xs text-gray-400 font-medium">
                    <span>{{ $banner->release_date }}</span>
                    <span class="px-2 py-0.5 bg-emerald-50 text-[#1a5c2a] rounded-md font-semibold">{{ $banner->tag }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">{{ $banner->title }}</h1>
                <div class="h-0.5 bg-emerald-100 w-16 rounded-full"></div>

                <div class="space-y-4 text-gray-700 text-sm sm:text-base leading-relaxed">
                    <p class="font-semibold text-emerald-900 border-l-4 border-[#1a5c2a] pl-4 bg-emerald-50 py-3 rounded-r-xl">
                        {{ $banner->description }}
                    </p>
                    @if($banner->content)
                        @foreach(array_filter(array_map('trim', preg_split('/\R\R+/', $banner->content))) as $para)
                            <p>{{ $para }}</p>
                        @endforeach
                    @endif
                </div>

                <div class="flex gap-3 pt-2">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 border-2 border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white font-semibold rounded-xl text-sm transition-all">
                        &larr; Kembali ke Beranda
                    </a>
                    <button type="button" onclick="window.copyShareLink(window.location.href, 'Tautan info berhasil disalin!')"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl text-sm transition-all cursor-pointer">
                        Bagikan
                    </button>
                </div>
            </article>

            <aside class="space-y-6">
                <div class="bg-[#1a5c2a] rounded-xl p-5 text-white space-y-3">
                    <h3 class="font-bold text-sm">Informasi Resmi</h3>
                    <div class="space-y-2 text-xs text-emerald-100">
                        <div class="flex justify-between border-b border-white/10 pb-2">
                            <span>Tanggal Rilis</span>
                            <span class="font-semibold text-white">{{ $banner->release_date }}</span>
                        </div>
                        <div class="flex justify-between border-b border-white/10 pb-2">
                            <span>Kategori</span>
                            <span class="font-semibold text-white">{{ $banner->tag }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Sumber</span>
                            <span class="font-semibold text-white">Pemdes {{ str_replace('Desa ', '', $siteSettings['village_name']) }}</span>
                        </div>
                    </div>
                </div>

                @if($otherBanners->isNotEmpty())
                    <div class="space-y-3">
                        <h3 class="font-bold text-gray-900 text-sm border-l-4 border-[#1a5c2a] pl-3">Info Lainnya</h3>
                        <div class="space-y-3">
                            @foreach($otherBanners as $ob)
                                <a href="{{ route('banner.show', $ob->slug) }}" class="flex gap-3 items-start group">
                                    <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                        <img src="{{ $ob->image }}" alt="{{ $ob->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <span class="text-[10px] text-[#1a5c2a] font-bold">{{ $ob->tag }}</span>
                                        <p class="text-xs font-semibold text-gray-800 line-clamp-2 leading-snug mt-0.5 group-hover:text-[#1a5c2a]">{{ $ob->title }}</p>
                                        <span class="text-[10px] text-gray-400">{{ $ob->release_date }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</div>
@endsection
