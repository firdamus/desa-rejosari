@extends('frontend.layouts.app')

@section('title', $pejabat->name . ' — Perangkat ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', $pejabat->name . ' (' . $pejabat->position . ') — ' . $pejabat->profile)
@section('og_image', $pejabat->image)

@section('content')
@php
    $typeColor = match($pejabat->type) {
        'Pimpinan' => 'bg-emerald-600',
        'Kasi / Kaur' => 'bg-indigo-600',
        'Kepala Dusun' => 'bg-amber-500',
        default => 'bg-gray-500',
    };
@endphp
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="pb-16" id="pejabat-detail-page">
        <div class="relative rounded-2xl overflow-hidden min-h-[280px] sm:h-80 bg-gray-900 shadow-md mb-8 flex flex-col justify-between p-5 sm:p-8">
            <img src="{{ asset('images/gedung-pemerintahan.jpg') }}" alt="Kantor Pemerintah" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t sm:bg-gradient-to-r from-black/90 via-black/65 to-black/30"></div>

            <div class="relative z-20">
                <a href="{{ route('tentang.index', 'pemerintahan') }}"
                   class="inline-flex items-center gap-1.5 bg-white text-gray-800 hover:bg-gray-100 font-semibold text-xs px-3 py-1.5 rounded-lg shadow transition-all">
                    &larr; Kembali
                </a>
            </div>

            <div class="relative z-20 flex flex-col sm:flex-row sm:items-end gap-4 sm:gap-6 pt-6">
                <div class="w-24 sm:w-36 h-32 sm:h-44 rounded-xl overflow-hidden border-4 border-white shadow-xl flex-shrink-0 bg-gray-100">
                    <img src="{{ $pejabat->image }}" alt="{{ $pejabat->name }}" class="w-full h-full object-cover object-top" />
                </div>
                <div class="pb-1 text-white space-y-1">
                    <span class="text-xs text-emerald-300 font-semibold block">Pemerintah {{ $siteSettings['village_name'] }}</span>
                    <h1 class="text-lg sm:text-3xl font-black leading-tight">{{ $pejabat->position }}</h1>
                    <h2 class="text-base sm:text-2xl font-bold text-emerald-200">{{ $pejabat->name }}</h2>
                    <div class="w-12 h-1 bg-amber-400 rounded-full mt-1"></div>
                    <p class="text-xs sm:text-sm text-gray-300">{{ $siteSettings['tagline'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <aside class="space-y-5">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-5 pt-5 pb-2">
                        <span class="px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-lg text-white shadow {{ $typeColor }}">{{ $pejabat->type }}</span>
                    </div>
                    <div class="p-5 space-y-3 text-xs">
                        <div>
                            <span class="block text-[10px] font-bold text-gray-400 uppercase">Jabatan</span>
                            <span class="font-semibold text-gray-800">{{ $pejabat->position }}</span>
                        </div>
                        @if($pejabat->period)
                            <div>
                                <span class="block text-[10px] font-bold text-gray-400 uppercase">Masa Jabatan</span>
                                <span class="font-semibold text-gray-800">{{ $pejabat->period }}</span>
                            </div>
                        @endif
                        <div>
                            <span class="block text-[10px] font-bold text-gray-400 uppercase">Alamat Kantor</span>
                            <span class="font-semibold text-gray-800">{{ $siteSettings['address'] }}</span>
                        </div>
                        @if($pejabat->contact)
                            <div>
                                <span class="block text-[10px] font-bold text-gray-400 uppercase">Kontak</span>
                                <span class="font-semibold text-gray-800">{{ $pejabat->contact }}</span>
                            </div>
                        @endif
                        <div>
                            <span class="block text-[10px] font-bold text-gray-400 uppercase">Email</span>
                            <span class="font-semibold text-gray-800">{{ $pejabat->email ?: $siteSettings['email'] }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('tentang.index', 'pemerintahan') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 border-2 border-[#1a5c2a] text-[#1a5c2a] hover:bg-[#1a5c2a] hover:text-white font-semibold rounded-xl text-sm transition-all">
                    &larr; Kembali ke Daftar Pejabat
                </a>
            </aside>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-4">
                    <h3 class="text-lg font-bold text-gray-900">Profil &amp; Tugas Pokok</h3>
                    <div class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <p>{{ $pejabat->profile }}</p>
                    </div>
                    @if($pejabat->quote)
                        <div class="bg-emerald-50 border-l-4 border-[#1a5c2a] rounded-r-xl p-4 mt-4">
                            <p class="text-sm italic text-emerald-900 font-medium leading-relaxed">
                                "{{ $pejabat->quote }}"
                            </p>
                            <span class="block text-xs text-gray-500 font-semibold mt-2">&ndash; {{ $pejabat->name }}</span>
                        </div>
                    @endif
                </div>

                @if($otherPejabat->isNotEmpty())
                    <div class="space-y-3">
                        <h3 class="text-base font-bold text-gray-900 border-l-4 border-[#1a5c2a] pl-3">Pejabat Lainnya</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($otherPejabat as $p)
                                <a href="{{ route('pejabat.show', $p->slug) }}" class="group bg-white border border-gray-100 rounded-xl overflow-hidden hover:shadow-md transition-all block">
                                    <div class="h-28 overflow-hidden bg-gray-100">
                                        <img src="{{ $p->image }}" alt="{{ $p->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300" />
                                    </div>
                                    <div class="p-2.5">
                                        <p class="font-bold text-xs text-gray-900 line-clamp-1 group-hover:text-[#1a5c2a]">{{ $p->name }}</p>
                                        <p class="text-[10px] text-gray-400 line-clamp-1 mt-0.5">{{ $p->position }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
