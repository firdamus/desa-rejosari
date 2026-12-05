@extends('frontend.layouts.app')

@section('title', 'Berita Desa — Portal ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@section('content')
<div class="pb-16" id="berita-section-container">
    {{-- Page Banner --}}
    <div class="relative bg-[#1a5c2a] h-40 sm:h-52 overflow-hidden mb-8">
        <img src="{{ asset('images/papan-nama-desa-rejosari.jpg') }}" alt="Berita Desa" class="w-full h-full object-cover opacity-20" />
        <div class="absolute inset-0 flex flex-col justify-center px-6 sm:px-12">
            <div class="max-w-7xl mx-auto w-full">
                <h1 class="text-3xl sm:text-4xl font-black text-white">
                    <span class="text-emerald-300">Berita</span> Desa
                </h1>
                <nav class="text-xs text-emerald-200 mt-1">Beranda &rsaquo; Berita</nav>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        {{-- Featured Berita --}}
        @if($showFeatured && $featuredNews)
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-0 bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm">
                <div class="relative h-64 lg:h-auto overflow-hidden bg-gray-100">
                    <img src="{{ $featuredNews->image }}" alt="{{ $featuredNews->title }}" class="w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-r from-black/30 to-transparent"></div>
                    <div class="absolute top-4 left-4">
                        <span class="px-2.5 py-1 bg-amber-400 text-gray-900 text-[10px] font-black rounded-lg uppercase tracking-wider">Berita Sorotan</span>
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex flex-col justify-center space-y-4">
                    <div class="flex items-center gap-3 text-xs text-gray-400">
                        <span>{{ $featuredNews->published_date }}</span>
                        <span>&bull; {{ number_format($featuredNews->views, 0, ',', '.') }} dibaca</span>
                    </div>
                    <a href="{{ route('berita.show', $featuredNews->slug) }}" class="text-xl sm:text-2xl font-bold text-gray-900 hover:text-[#1a5c2a] transition-colors leading-tight">
                        {{ $featuredNews->title }}
                    </a>
                    <p class="text-gray-600 text-sm line-clamp-3">{{ $featuredNews->description }}</p>
                    <a href="{{ route('berita.show', $featuredNews->slug) }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl text-sm w-fit transition-all">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </section>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-3 space-y-6">
                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('berita.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="hidden" name="category" value="{{ $category }}">
                    <div class="relative flex-1">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari berita..."
                            class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400 bg-white"
                        />
                    </div>
                    <select name="sort" onchange="this.form.submit()" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-400 bg-white">
                        <option value="baru" @selected($sort === 'baru')>Terbaru</option>
                        <option value="lama" @selected($sort === 'lama')>Terlama</option>
                        <option value="populer" @selected($sort === 'populer')>Terpopuler</option>
                    </select>
                    <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl text-sm cursor-pointer">
                        Cari
                    </button>
                </form>

                {{-- Category Pills --}}
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('berita.index', ['q' => $search, 'sort' => $sort, 'category' => 'Semua']) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all border {{ $category === 'Semua' ? 'bg-[#1a5c2a] text-white border-[#1a5c2a]' : 'bg-white text-gray-600 border-gray-200 hover:border-[#1a5c2a] hover:text-[#1a5c2a]' }}">
                        Semua
                    </a>
                    @foreach($allCategories as $cat)
                        <a href="{{ route('berita.index', ['q' => $search, 'sort' => $sort, 'category' => $cat]) }}"
                           class="px-4 py-1.5 rounded-full text-xs font-semibold transition-all border {{ $category === $cat ? 'bg-[#1a5c2a] text-white border-[#1a5c2a]' : 'bg-white text-gray-600 border-gray-200 hover:border-[#1a5c2a] hover:text-[#1a5c2a]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-gray-400">
                    Menampilkan <strong>{{ $beritas->total() }}</strong> berita lainnya dari total {{ $totalAllBerita }} rilis
                    @if($search !== '' || $category !== 'Semua')
                        <a href="{{ route('berita.index') }}" class="ml-2 text-[#1a5c2a] hover:underline font-semibold">Hapus Filter</a>
                    @endif
                </p>

                @if($beritas->isEmpty())
                    <div class="text-center py-16 bg-white border border-dashed border-gray-200 rounded-xl">
                        <p class="text-gray-500 font-medium">Tidak ditemukan berita lainnya.</p>
                        <p class="text-xs text-gray-400 mt-1">Coba kata kunci atau kategori lain.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        @foreach($beritas as $news)
                            <a href="{{ route('berita.show', $news->slug) }}"
                               class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition-all flex flex-col">
                                <div class="relative h-44 overflow-hidden bg-gray-100">
                                    <img src="{{ $news->image }}" alt="{{ $news->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                                    <div class="absolute top-2 left-2 px-2 py-0.5 bg-white/95 text-emerald-800 text-[10px] font-bold rounded-md shadow-sm">{{ $news->category }}</div>
                                </div>
                                <div class="p-4 flex-1 flex flex-col gap-2">
                                    <div class="flex items-center text-[11px] text-gray-400 gap-3">
                                        <span>{{ $news->published_date }}</span>
                                        <span class="inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            {{ number_format($news->views, 0, ',', '.') }} dibaca
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-gray-900 group-hover:text-[#1a5c2a] transition-colors line-clamp-2 text-sm flex-1">{{ $news->title }}</h4>
                                    <p class="text-xs text-gray-500 line-clamp-2">{{ $news->description }}</p>
                                    <span class="text-xs font-bold text-[#1a5c2a] mt-1">Baca Selengkapnya &rsaquo;</span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    @if($beritas->hasPages())
                        <div class="pt-4">{{ $beritas->links() }}</div>
                    @endif
                @endif
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6">
                <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm space-y-3">
                    <h3 class="font-bold text-gray-900 text-sm border-l-4 border-[#1a5c2a] pl-3">Kategori Berita</h3>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('berita.index', ['category' => 'Semua']) }}"
                               class="w-full text-left text-sm py-2 px-3 rounded-lg transition-colors flex justify-between items-center {{ $category === 'Semua' ? 'bg-emerald-50 text-[#1a5c2a] font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                <span>Semua</span>
                                <span class="text-xs bg-gray-100 text-gray-500 rounded-full px-2 py-0.5">{{ $totalAllBerita }}</span>
                            </a>
                        </li>
                        @foreach($allCategories as $cat)
                            <li>
                                <a href="{{ route('berita.index', ['category' => $cat]) }}"
                                   class="w-full text-left text-sm py-2 px-3 rounded-lg transition-colors flex justify-between items-center {{ $category === $cat ? 'bg-emerald-50 text-[#1a5c2a] font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <span>{{ $cat }}</span>
                                    <span class="text-xs bg-gray-100 text-gray-500 rounded-full px-2 py-0.5">{{ $categoryCounts[$cat] ?? 0 }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <form action="{{ route('newsletter.store') }}" method="POST" class="bg-[#1a5c2a] rounded-xl p-5 text-white space-y-3">
                    @csrf
                    <h3 class="font-bold text-sm">Dapatkan Info Terbaru</h3>
                    <p class="text-xs text-emerald-200 leading-relaxed">Berlangganan newsletter untuk menerima berita dan informasi penting dari {{ $siteSettings['village_name'] }}.</p>
                    <input type="email" name="email" required placeholder="Masukkan email Anda" class="w-full px-3 py-2 rounded-lg text-sm text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-300" />
                    @error('email', 'newsletter')
                        <p class="text-[11px] text-amber-300 font-semibold">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="w-full py-2 bg-amber-400 hover:bg-amber-500 text-gray-900 font-bold rounded-lg text-sm transition-all cursor-pointer">
                        Berlangganan &rarr;
                    </button>
                </form>
            </aside>
        </div>
    </div>
</div>
@endsection
