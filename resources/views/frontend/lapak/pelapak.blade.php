@extends('frontend.layouts.app')

@section('title', $pelapak->name . ' — Pelapak UMKM Rejosari')

@section('content')
@php
    $waMsg = "Halo *{$pelapak->name}*, saya ingin mengetahui lebih lanjut mengenai produk-produk yang Anda jual di Lapak Desa Rejosari. Terima kasih.";
    $waUrl = 'https://wa.me/' . $pelapak->phone . '?text=' . rawurlencode($waMsg);
    $products = $pelapak->products;
@endphp

<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 space-y-10 pb-16">
    <a href="{{ route('lapak.index') }}" class="inline-flex items-center space-x-2 text-emerald-700 hover:text-emerald-900 font-semibold text-sm transition-colors">
        &larr; Kembali ke Lapak
    </a>

    <div class="bg-white rounded-2xl overflow-hidden border border-emerald-100 shadow-md">
        <div class="bg-emerald-950 p-8 relative overflow-hidden">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-5">
                <img src="{{ $pelapak->avatar }}" alt="{{ $pelapak->name }}" class="h-24 w-24 rounded-2xl object-cover border-2 border-emerald-500 shadow-lg shrink-0" />
                <div class="space-y-1.5 text-white">
                    <span class="text-[10px] font-extrabold text-emerald-400 uppercase tracking-widest block">UMKM Lapak Desa Rejosari</span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">{{ $pelapak->name }}</h1>
                    <p class="text-emerald-200 text-sm">{{ $pelapak->address }}</p>
                    <div class="pt-2">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-xl text-sm transition-colors shadow-md">
                            WhatsApp Pelapak
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-8 py-5 border-b border-gray-100 flex flex-wrap gap-6">
            <div class="text-center">
                <span class="block text-2xl font-black text-emerald-700">{{ $products->count() }}</span>
                <span class="text-xs text-gray-500 font-medium">Total Produk</span>
            </div>
            <div class="text-center">
                <span class="block text-2xl font-black text-emerald-700">{{ $products->where('is_available', true)->count() }}</span>
                <span class="text-xs text-gray-500 font-medium">Produk Tersedia</span>
            </div>
            <div class="text-center">
                <span class="block text-2xl font-black text-emerald-700">{{ $products->pluck('category')->unique()->count() }}</span>
                <span class="text-xs text-gray-500 font-medium">Kategori</span>
            </div>
        </div>
    </div>

    <div class="space-y-5">
        <h2 class="text-xl font-bold text-gray-900 border-l-4 border-emerald-600 pl-3">Produk dari {{ $pelapak->name }}</h2>

        @if($products->isEmpty())
            <div class="text-center py-12 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                <p class="text-gray-500 font-medium">Belum ada produk dari pelapak ini.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $prod)
                    <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col">
                        <a href="{{ route('lapak.show', $prod->slug) }}" class="relative h-48 bg-gray-50 overflow-hidden block">
                            <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                            <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                                <span class="px-2 py-0.5 bg-white/95 text-emerald-800 text-[9px] font-extrabold rounded-md uppercase">{{ $prod->category }}</span>
                                <span class="px-2 py-0.5 text-[9px] font-extrabold rounded-md text-white {{ $prod->is_available ? 'bg-emerald-600' : 'bg-red-600' }}">
                                    {{ $prod->is_available ? 'STOK READY' : 'STOK HABIS' }}
                                </span>
                            </div>
                        </a>

                        <div class="p-5 flex flex-col flex-1 justify-between space-y-3">
                            <a href="{{ route('lapak.show', $prod->slug) }}" class="space-y-1 block">
                                <h4 class="font-extrabold text-gray-900 group-hover:text-emerald-700 transition-colors line-clamp-1">{{ $prod->name }}</h4>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-emerald-600 font-black text-lg">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-gray-400 font-bold">/ {{ $prod->unit }}</span>
                                </div>
                                <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">{{ $prod->description }}</p>
                            </a>

                            <div class="flex gap-2 pt-1">
                                @if($prod->is_available)
                                    <a href="https://wa.me/{{ $pelapak->phone }}?text={{ rawurlencode("Halo *{$pelapak->name}*, saya tertarik membeli *{$prod->name}* (Rp " . number_format($prod->price, 0, ',', '.') . "/{$prod->unit}). Apakah stok masih tersedia?") }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-lg text-xs transition-colors">
                                        WhatsApp
                                    </a>
                                @else
                                    <button disabled class="flex-1 px-3 py-2.5 bg-gray-100 text-gray-400 font-bold rounded-lg text-xs cursor-not-allowed">Stok Habis</button>
                                @endif
                                <a href="{{ route('lapak.show', $prod->slug) }}"
                                   class="px-3 py-2.5 border border-gray-200 hover:bg-gray-50 text-gray-600 rounded-lg text-xs font-semibold">
                                    Detail &rsaquo;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
