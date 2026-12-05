@extends('frontend.layouts.app')

@section('title', 'Transparansi APBDes — ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', 'Transparansi Anggaran Pendapatan dan Belanja Desa (APBDes) ' . ($siteSettings['village_name'] ?? 'Desa Rejosari') . ' Tahun ' . $selectedYear)

@section('content')
@php
    $pctPendapatan = $summary['pendapatan_anggaran'] > 0 ? round(($summary['pendapatan_realisasi'] / $summary['pendapatan_anggaran']) * 100, 1) : 0;
    $pctBelanja = $summary['belanja_anggaran'] > 0 ? round(($summary['belanja_realisasi'] / $summary['belanja_anggaran']) * 100, 1) : 0;
    $pctPembiayaan = $summary['pembiayaan_anggaran'] > 0 ? round(($summary['pembiayaan_realisasi'] / $summary['pembiayaan_anggaran']) * 100, 1) : 0;
@endphp
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 pb-16 space-y-8">
    <div class="bg-white border border-emerald-100 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
        <div class="space-y-1.5">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest block">Akuntabilitas Keuangan Desa</span>
            <h1 class="text-2xl sm:text-3xl font-black text-emerald-950 tracking-tight">Transparansi APBDes {{ $selectedYear }}</h1>
            <p class="text-xs sm:text-sm text-gray-500 max-w-2xl">
                Rincian Pendapatan, Belanja, Pembiayaan, serta tingkat realisasi Anggaran Pendapatan dan Belanja {{ $siteSettings['village_name'] }}, {{ $siteSettings['district_name'] }}.
            </p>
        </div>
        @if($availableYears->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach($availableYears as $y)
                    <a href="{{ route('apbdes.index', ['tahun' => $y]) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold border transition-all {{ $selectedYear === (int) $y ? 'bg-[#1a5c2a] text-white border-[#1a5c2a]' : 'bg-white text-gray-600 border-gray-200 hover:border-[#1a5c2a]' }}">
                        Tahun {{ $y }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Ringkasan 3 Pilar --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-gradient-to-br from-[#144722] to-emerald-800 text-white rounded-2xl p-6 shadow-sm space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-200">Total Pendapatan Desa</span>
            <div class="text-2xl sm:text-3xl font-black">Rp {{ number_format($summary['pendapatan_anggaran'], 0, ',', '.') }}</div>
            <div class="text-xs text-emerald-100">Realisasi: <strong>Rp {{ number_format($summary['pendapatan_realisasi'], 0, ',', '.') }}</strong> ({{ $pctPendapatan }}%)</div>
            <div class="h-2 bg-white/20 rounded-full overflow-hidden"><div style="width: {{ min(100, $pctPendapatan) }}%" class="h-full bg-amber-400"></div></div>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Total Belanja Desa</span>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">Rp {{ number_format($summary['belanja_anggaran'], 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">Realisasi: <strong class="text-gray-900">Rp {{ number_format($summary['belanja_realisasi'], 0, ',', '.') }}</strong> ({{ $pctBelanja }}%)</div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden"><div style="width: {{ min(100, $pctBelanja) }}%" class="h-full bg-amber-500"></div></div>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm space-y-3">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Pembiayaan Desa</span>
            <div class="text-2xl sm:text-3xl font-black text-gray-900">Rp {{ number_format($summary['pembiayaan_anggaran'], 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500">Realisasi: <strong class="text-gray-900">Rp {{ number_format($summary['pembiayaan_realisasi'], 0, ',', '.') }}</strong> ({{ $pctPembiayaan }}%)</div>
            <div class="h-2 bg-gray-100 rounded-full overflow-hidden"><div style="width: {{ min(100, $pctPembiayaan) }}%" class="h-full bg-indigo-500"></div></div>
        </div>
    </div>

    {{-- Detail per Kategori --}}
    @foreach([
        ['title' => '1. Pendapatan Desa', 'items' => $pendapatan, 'bar' => 'bg-emerald-600'],
        ['title' => '2. Belanja Desa per Bidang', 'items' => $belanja, 'bar' => 'bg-amber-500'],
        ['title' => '3. Pembiayaan Desa', 'items' => $pembiayaan, 'bar' => 'bg-indigo-600'],
    ] as $section)
        <section class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm space-y-4">
            <h2 class="font-extrabold text-gray-900 text-base border-l-4 border-[#1a5c2a] pl-3">{{ $section['title'] }}</h2>
            @if($section['items']->isEmpty())
                <p class="text-xs text-gray-400">Belum ada data pada kategori ini untuk tahun {{ $selectedYear }}.</p>
            @else
                <div class="space-y-4">
                    @foreach($section['items'] as $item)
                        <div class="p-4 bg-slate-50/70 border border-gray-100 rounded-xl space-y-2">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <div>
                                    <h3 class="font-bold text-gray-900 text-sm">{{ $item->uraian }}</h3>
                                    @if($item->keterangan)<p class="text-xs text-gray-500">{{ $item->keterangan }}</p>@endif
                                </div>
                                <div class="text-xs sm:text-right shrink-0">
                                    <span class="block text-gray-500">Anggaran: <strong class="text-gray-900">Rp {{ number_format($item->anggaran, 0, ',', '.') }}</strong></span>
                                    <span class="block text-emerald-700 font-bold">Realisasi: Rp {{ number_format($item->realisasi, 0, ',', '.') }} ({{ $item->persentase }}%)</span>
                                </div>
                            </div>
                            <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div style="width: {{ $item->persentase }}%" class="h-full {{ $section['bar'] }} rounded-full"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    @endforeach
</div>
@endsection
