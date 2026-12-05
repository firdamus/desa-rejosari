@extends('frontend.layouts.app')

@section('title', 'Lapak Desa — UMKM Desa Rejosari')

@section('content')
<div class="pb-16" id="lapak-section">
    {{-- Page Banner --}}
    <div class="relative bg-[#1a5c2a] h-56 sm:h-72 overflow-hidden mb-8">
        <img src="{{ asset('images/lapak.jpg') }}" alt="Lapak Desa" class="w-full h-full object-cover opacity-30" />
        <div class="absolute inset-0 flex flex-col justify-center px-6 sm:px-12">
            <div class="max-w-7xl mx-auto w-full space-y-3">
                <span class="text-emerald-300 italic text-sm">Dari Desa, Untuk Kita Semua</span>
                <h1 class="text-3xl sm:text-5xl font-black text-white">Lapak Desa Rejosari</h1>
                <p class="text-emerald-100 text-sm max-w-lg">Dukung produk lokal dan UMKM Desa Rejosari. Belanja mudah, aman, dan bantu perekonomian desa berkembang.</p>
                <form method="GET" action="{{ route('lapak.index') }}" class="flex items-center gap-3 mt-2 max-w-md">
                    <input type="hidden" name="category" value="{{ $category }}">
                    <input type="hidden" name="pelapak" value="{{ $pelapakSlug }}">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari produk desa..."
                        class="flex-1 px-4 py-2.5 rounded-xl text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-400 bg-white"
                    />
                    <button type="submit" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all cursor-pointer">
                        Cari
                    </button>
                </form>
                <div class="hidden sm:flex flex-wrap gap-4 text-xs text-emerald-200 pt-1">
                    <div class="flex items-center gap-1.5"><div><span class="font-semibold text-white text-xs">Produk Lokal Berkualitas</span><span class="text-emerald-300 block text-[10px]">Langsung dari warga desa</span></div></div>
                    <div class="flex items-center gap-1.5"><div><span class="font-semibold text-white text-xs">Dukung Ekonomi Desa</span><span class="text-emerald-300 block text-[10px]">Setiap pembelian bantu desa maju</span></div></div>
                    <div class="flex items-center gap-1.5"><div><span class="font-semibold text-white text-xs">Aman &amp; Terpercaya</span><span class="text-emerald-300 block text-[10px]">Transaksi mudah &amp; aman</span></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="flex flex-col lg:flex-row gap-8" id="lapak-main-layout">
            {{-- SIDEBAR KIRI --}}
            <aside class="w-full lg:w-64 flex-shrink-0 space-y-5">
                <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm border-l-4 border-[#1a5c2a] pl-3">Kategori Produk</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('lapak.index', ['q' => $search, 'category' => 'Semua', 'pelapak' => $pelapakSlug]) }}"
                               class="w-full text-left flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $category === 'Semua' ? 'bg-[#1a5c2a] text-white' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]' }}">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $category === 'Semua' ? 'bg-emerald-300' : 'bg-emerald-400' }}"></span>
                                    Semua Produk
                                </span>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md {{ $category === 'Semua' ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-500' }}">{{ $totalAllProducts }}</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('lapak.index', ['q' => $search, 'category' => $cat, 'pelapak' => $pelapakSlug]) }}"
                                   class="w-full text-left flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $category === $cat ? 'bg-[#1a5c2a] text-white' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]' }}">
                                    <span class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full flex-shrink-0 {{ $category === $cat ? 'bg-emerald-300' : 'bg-emerald-400' }}"></span>
                                        {{ $cat }}
                                    </span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-md {{ $category === $cat ? 'bg-white/25 text-white' : 'bg-gray-100 text-gray-500' }}">{{ $categoryCounts[$cat] ?? 0 }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm border-l-4 border-amber-400 pl-3">Pelapak</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('lapak.index', ['q' => $search, 'category' => $category, 'pelapak' => 'Semua']) }}"
                               class="block w-full text-left px-3 py-2.5 rounded-xl text-xs font-semibold transition-all {{ $pelapakSlug === 'Semua' ? 'bg-[#1a5c2a] text-white' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]' }}">
                                Semua Pelapak
                            </a>
                        </li>
                        @foreach($pelapaks as $pel)
                            <li>
                                <a href="{{ route('lapak.index', ['q' => $search, 'category' => $category, 'pelapak' => $pel->slug]) }}"
                                   class="w-full text-left flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold transition-all {{ $pelapakSlug === $pel->slug ? 'bg-[#1a5c2a] text-white' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#1a5c2a]' }}">
                                    <img src="{{ $pel->avatar }}" alt="{{ $pel->name }}" class="w-7 h-7 rounded-lg object-cover flex-shrink-0 bg-gray-100" />
                                    <span class="line-clamp-1">{{ $pel->name }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if($search !== '' || $category !== 'Semua' || $pelapakSlug !== 'Semua')
                    <a href="{{ route('lapak.index') }}" class="block text-center w-full py-2.5 text-xs font-bold text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition-all">
                        Hapus Semua Filter
                    </a>
                @endif
            </aside>

            {{-- KONTEN UTAMA --}}
            <div class="flex-1 min-w-0 space-y-5">
                <div class="flex items-center justify-between text-xs text-gray-500 bg-white border border-gray-100 rounded-xl px-4 py-2.5 shadow-sm">
                    <span>Menampilkan <strong class="text-gray-900">{{ $products->total() }}</strong> produk</span>
                    @if($category !== 'Semua' || $selectedPelapak)
                        <span class="text-[#1a5c2a] font-semibold">
                            @if($category !== 'Semua')<span class="mr-2">{{ $category }}</span>@endif
                            @if($selectedPelapak)<span>{{ $selectedPelapak->name }}</span>@endif
                        </span>
                    @endif
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-16 bg-white border border-dashed border-gray-200 rounded-2xl">
                        <p class="text-gray-500 font-medium">Produk tidak ditemukan.</p>
                        <p class="text-xs text-gray-400 mt-1">Coba kata kunci atau filter lain.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                        @foreach($products as $prod)
                            <div class="group bg-white rounded-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 flex flex-col">
                                <div class="relative h-48 bg-gray-50 overflow-hidden">
                                    <a href="{{ route('lapak.show', $prod->slug) }}" class="block w-full h-full">
                                        <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                    </a>
                                    <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
                                        <span class="px-2 py-0.5 bg-white/95 text-emerald-800 text-[9px] font-extrabold rounded-md uppercase shadow-sm">{{ $prod->category }}</span>
                                        <span class="px-2 py-0.5 text-[9px] font-extrabold rounded-md shadow-sm text-white {{ $prod->is_available ? 'bg-[#1a5c2a]' : 'bg-red-600' }}">
                                            {{ $prod->is_available ? 'STOK READY' : 'STOK HABIS' }}
                                        </span>
                                    </div>
                                    <button type="button"
                                            onclick="window.copyShareLink('{{ route('lapak.show', $prod->slug) }}', 'Tautan produk berhasil disalin!')"
                                            class="absolute bottom-2.5 right-2.5 px-2 py-1 bg-black/55 hover:bg-black/75 text-white text-[10px] rounded-lg transition-colors cursor-pointer"
                                            title="Bagikan">
                                        Bagikan
                                    </button>
                                </div>
                                <a href="{{ route('lapak.show', $prod->slug) }}" class="p-4 flex-1 flex flex-col gap-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wide">{{ $prod->pelapak?->name }}</span>
                                    <h4 class="font-extrabold text-gray-900 group-hover:text-[#1a5c2a] transition-colors text-sm line-clamp-1">{{ $prod->name }}</h4>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-[#1a5c2a] font-black text-base">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                        <span class="text-[10px] text-gray-400 font-bold">/ {{ $prod->unit }}</span>
                                    </div>
                                    <p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed flex-1">{{ $prod->description }}</p>
                                    <div class="flex items-center justify-between text-xs font-bold text-[#1a5c2a] pt-2 border-t border-gray-100 mt-auto">
                                        <span>Lihat Detail</span>
                                        <span>&rsaquo;</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="pt-4">{{ $products->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
