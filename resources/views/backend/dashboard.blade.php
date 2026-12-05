@extends('backend.layouts.app')

@section('title', 'Dashboard Admin — Portal Desa Rejosari')
@section('heading', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
    @foreach([
        ['label' => 'Berita Desa', 'val' => $stats['berita'], 'route' => 'admin.berita.index'],
        ['label' => 'Info Terkini', 'val' => $stats['banners'], 'route' => 'admin.banners.index'],
        ['label' => 'Permohonan Surat', 'val' => $stats['surat'], 'route' => 'admin.surat.index'],
        ['label' => 'Pos APBDes', 'val' => $stats['apbdes'], 'route' => 'admin.apbdes.index'],
        ['label' => 'Perangkat Desa', 'val' => $stats['pejabat'], 'route' => 'admin.pejabat.index'],
        ['label' => 'Agenda Kegiatan', 'val' => $stats['kegiatan'], 'route' => 'admin.kegiatan.index'],
        ['label' => 'Galeri Foto', 'val' => $stats['galeri'], 'route' => 'admin.galeri.index'],
        ['label' => 'Pelapak UMKM', 'val' => $stats['pelapak'], 'route' => 'admin.pelapak.index'],
        ['label' => 'Produk Lapak', 'val' => $stats['products'], 'route' => 'admin.produk.index'],
        ['label' => 'Saran & Aduan', 'val' => $stats['saran'], 'route' => 'admin.saran.index'],
        ['label' => 'Newsletter', 'val' => $stats['newsletter'], 'route' => 'admin.newsletter.index'],
        ['label' => 'Total Dibaca', 'val' => number_format($stats['total_views'], 0, ',', '.'), 'route' => 'admin.berita.index'],
    ] as $card)
        <a href="{{ route($card['route']) }}" class="bg-white border border-gray-100 hover:border-emerald-200 rounded-2xl p-4 shadow-xs hover:shadow-md transition-all">
            <span class="block text-[11px] font-bold text-gray-400 uppercase">{{ $card['label'] }}</span>
            <span class="block text-2xl font-black text-emerald-950 mt-1">{{ $card['val'] }}</span>
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-900 text-sm">Permohonan Surat Terbaru</h2>
            <a href="{{ route('admin.surat.index') }}" class="text-xs font-bold text-[#1a5c2a] hover:underline">Kelola &rarr;</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentSurats as $s)
                <div class="p-4 text-xs space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-mono font-bold text-[#1a5c2a]">{{ $s->tracking_code }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800">{{ $s->status }}</span>
                    </div>
                    <p class="font-bold text-gray-900">{{ $s->jenis_surat }}</p>
                    <p class="text-gray-500">{{ $s->nama_pemohon }} &bull; {{ $s->dusun }}</p>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-gray-400">Belum ada permohonan surat.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-900 text-sm">Saran &amp; Pengaduan Terbaru</h2>
            <a href="{{ route('admin.saran.index') }}" class="text-xs font-bold text-[#1a5c2a] hover:underline">Kelola &rarr;</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentSarans as $s)
                <div class="p-4 text-xs space-y-1">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-800">{{ $s->name }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-[#1a5c2a]">{{ $s->status }}</span>
                    </div>
                    <p class="text-gray-600 line-clamp-2">"{{ $s->message }}"</p>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-gray-400">Belum ada saran masuk.</div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-bold text-gray-900 text-sm">Berita Terbaru</h2>
            <a href="{{ route('admin.berita.index') }}" class="text-xs font-bold text-[#1a5c2a] hover:underline">Kelola &rarr;</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentBeritas as $b)
                <div class="p-4 text-xs flex items-center gap-3">
                    <img src="{{ $b->image }}" alt="" class="w-12 h-9 rounded-lg object-cover shrink-0 bg-gray-100" />
                    <div class="min-w-0">
                        <p class="font-bold text-gray-900 line-clamp-1">{{ $b->title }}</p>
                        <p class="text-gray-400">{{ $b->published_date }} &bull; {{ number_format($b->views, 0, ',', '.') }} dibaca</p>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-gray-400">Belum ada berita.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
