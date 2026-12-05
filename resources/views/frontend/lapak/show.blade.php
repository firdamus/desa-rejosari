@extends('frontend.layouts.app')

@section('title', $product->name . ' — Lapak ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', $product->description)
@section('og_image', $product->image)
@section('og_type', 'product')

@section('content')
@php
    $pelapak = $product->pelapak;
    $waMsg = "Halo *{$pelapak->name}*, saya tertarik untuk membeli produk Anda di Lapak Desa Rejosari:\n\n*Nama Produk:* {$product->name}\n*Harga:* Rp " . number_format($product->price, 0, ',', '.') . "/{$product->unit}\n\nApakah stok masih tersedia dan bisa dikirim? Terima kasih.";
    $waUrl = 'https://wa.me/' . $pelapak->phone . '?text=' . rawurlencode($waMsg);
@endphp

<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 space-y-6 pb-16" id="lapak-detail-page">
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('lapak.index') }}" class="inline-flex items-center gap-1.5 text-[#1a5c2a] hover:text-[#134520] font-semibold">
            &larr; Lapak Desa
        </a>
        <span>/</span>
        <span class="text-gray-400 truncate max-w-xs">{{ $product->name }}</span>
    </div>

    <div class="bg-white rounded-2xl overflow-hidden border border-emerald-100 shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-12">
            <div class="md:col-span-5 h-72 sm:h-96 relative bg-gray-50">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover" />
                <div class="absolute top-4 left-4">
                    <span class="px-3 py-1 font-extrabold text-[10px] rounded-lg shadow-md text-white uppercase tracking-wider {{ $product->is_available ? 'bg-emerald-600' : 'bg-red-600' }}">
                        {{ $product->is_available ? 'STOK READY' : 'STOK HABIS' }}
                    </span>
                </div>
            </div>

            <div class="md:col-span-7 p-6 sm:p-8 space-y-6">
                <div class="space-y-1.5">
                    <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest block">Kategori: {{ $product->category }}</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-emerald-950 tracking-tight leading-tight">{{ $product->name }}</h1>
                </div>

                <div class="bg-emerald-50 border border-emerald-100 px-4 py-3 rounded-xl flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-emerald-800 uppercase font-bold block">Harga Jual Unit</span>
                        <span class="text-2xl font-black text-emerald-950">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    <span class="text-xs font-bold text-gray-500 bg-white/70 px-3 py-1 rounded-md border border-emerald-100">Per {{ $product->unit }}</span>
                </div>

                <div class="space-y-1">
                    <span class="text-[10px] uppercase font-extrabold text-gray-400">Deskripsi Kegunaan</span>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="border-t border-gray-100 pt-4 space-y-3">
                    <span class="text-[10px] uppercase font-extrabold text-gray-400">Tentang UMKM Pelapak</span>
                    <a href="{{ route('pelapak.show', $pelapak->slug) }}"
                       class="flex items-center space-x-3.5 hover:bg-emerald-50 p-2 rounded-xl transition-colors -mx-2">
                        <img src="{{ $pelapak->avatar }}" alt="{{ $pelapak->name }}" class="h-11 w-11 rounded-lg object-cover bg-gray-100" />
                        <div class="space-y-0.5 flex-1">
                            <span class="block font-black text-gray-900 text-sm">{{ $pelapak->name }}</span>
                            <span class="text-xs text-gray-500 font-medium">{{ $pelapak->address }}</span>
                        </div>
                        <span class="text-emerald-600 font-bold">&rsaquo;</span>
                    </a>
                </div>

                @if($otherProducts->isNotEmpty())
                    <div class="border-t border-gray-100 pt-4 space-y-3">
                        <span class="text-[10px] uppercase font-extrabold text-gray-400 block">Produk Lain dari Pelapak Ini</span>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($otherProducts as $prod)
                                <a href="{{ route('lapak.show', $prod->slug) }}"
                                   class="p-2.5 bg-gray-50 hover:bg-emerald-50 hover:border-emerald-200 border border-transparent rounded-lg transition-all space-y-1 block">
                                    <span class="text-xs font-bold text-gray-800 line-clamp-1 block">{{ $prod->name }}</span>
                                    <span class="text-[11px] text-emerald-700 font-extrabold block">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="border-t border-gray-100 pt-4 flex flex-col sm:flex-row gap-3">
                    @if($product->is_available)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                           class="flex-1 flex items-center justify-center space-x-2 px-5 py-3.5 bg-[#25D366] hover:bg-[#1ebe5d] text-white font-bold rounded-xl text-xs sm:text-sm shadow-md transition-colors">
                            <span>Pesan via WhatsApp</span>
                        </a>
                    @else
                        <button disabled class="flex-1 px-5 py-3.5 bg-gray-100 text-gray-400 font-bold rounded-xl text-xs sm:text-sm cursor-not-allowed">
                            Stok Sedang Habis
                        </button>
                    @endif
                    <button type="button" onclick="window.copyShareLink(window.location.href, 'Tautan produk berhasil disalin!')"
                            class="px-5 py-3.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold rounded-xl text-xs sm:text-sm cursor-pointer">
                        Bagikan Link
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
