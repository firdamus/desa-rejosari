@extends('frontend.layouts.app')

@section('title', 'Data Monografi Desa — Portal ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@section('content')
@php
    $totalPop = max(1, (int) ($kependudukan['totalPopulation'] ?? 4824));
    $totalKK = (int) ($kependudukan['totalKK'] ?? 1248);
    $maleCount = (int) ($kependudukan['maleCount'] ?? 2450);
    $femaleCount = (int) ($kependudukan['femaleCount'] ?? 2374);
    $malePercent = min(100, (int) round(($maleCount / $totalPop) * 100));
    $femalePercent = max(0, 100 - $malePercent);
    $relColors = ['bg-emerald-600', 'bg-blue-500', 'bg-cyan-500', 'bg-red-500', 'bg-amber-500'];

    $ageGroups = collect($kependudukan['ageGroups'] ?? []);
    $topAgeGroup = $ageGroups->sortByDesc('value')->first();
    $religions = collect($kependudukan['religions'] ?? []);
    $topReligion = $religions->sortByDesc('value')->first();
@endphp

<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="space-y-10 pb-16" id="monografi-section">
        {{-- Page Header --}}
        <div class="bg-white border border-emerald-100 rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm">
            <div class="space-y-2">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest block">STATISTIK MUTAKHIR</span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 tracking-tight">Data Monografi {{ $siteSettings['village_name'] }}</h1>
                <p class="text-gray-500 text-sm max-w-xl">
                    Sajian statistik lengkap kependudukan, kondisi sosial ekonomi, persebaran 6 dusun, tingkat pendidikan, dan prasarana umum {{ $siteSettings['village_name'] }}, {{ $siteSettings['district_name'] }}.
                </p>
            </div>
            <div class="flex flex-col sm:items-end gap-3 w-full lg:w-auto">
                <div class="flex flex-nowrap sm:flex-wrap overflow-x-auto touch-scroll gap-2 pb-1 print:hidden">
                    @foreach(['kependudukan' => 'Kependudukan', 'sosial-ekonomi' => 'Sosial Ekonomi', 'prasarana' => 'Prasarana'] as $k => $lbl)
                        <a href="{{ route('monografi.index', $k) }}"
                           class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap shrink-0 transition-all border {{ $sub === $k ? 'bg-[#1a5c2a] text-white border-[#1a5c2a] shadow-sm' : 'bg-white text-gray-600 border-slate-300 hover:border-[#1a5c2a] hover:text-[#1a5c2a]' }}">
                            {{ $lbl }}
                        </a>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-2 print:hidden">
                    <button type="button" onclick="window.print()" class="flex-1 sm:flex-none px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold cursor-pointer">
                        Cetak / Simpan PDF
                    </button>
                    <a href="{{ route('monografi.export') }}" class="flex-1 sm:flex-none text-center px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-[#1a5c2a] border border-emerald-300 rounded-xl text-xs font-bold">
                        Unduh CSV
                    </a>
                </div>
            </div>
        </div>

        {{-- KEPENDUDUKAN --}}
        @if($sub === 'kependudukan')
            <div class="space-y-8 animate-fade-in" id="monografi-kependudukan">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs space-y-4">
                        <span class="text-xs font-bold text-gray-500 uppercase">Jumlah Penduduk</span>
                        <div class="space-y-1">
                            <h3 class="text-3xl font-extrabold text-emerald-950 tracking-tight">{{ number_format($totalPop, 0, ',', '.') }}</h3>
                            <p class="text-xs text-gray-400">Jiwa terdaftar aktif</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs space-y-4">
                        <span class="text-xs font-bold text-gray-500 uppercase">Kepala Keluarga (KK)</span>
                        <div class="space-y-1">
                            <h3 class="text-3xl font-extrabold text-emerald-950 tracking-tight">{{ number_format($totalKK, 0, ',', '.') }}</h3>
                            <p class="text-xs text-gray-400">Administrasi Kartu Keluarga</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs space-y-4">
                        <span class="text-xs font-bold text-gray-500 uppercase">Laki-Laki</span>
                        <div class="space-y-1">
                            <h3 class="text-3xl font-extrabold text-blue-950 tracking-tight">{{ number_format($maleCount, 0, ',', '.') }}</h3>
                            <p class="text-xs text-gray-400">Komposisi {{ $malePercent }}%</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs space-y-4">
                        <span class="text-xs font-bold text-gray-500 uppercase">Perempuan</span>
                        <div class="space-y-1">
                            <h3 class="text-3xl font-extrabold text-pink-950 tracking-tight">{{ number_format($femaleCount, 0, ',', '.') }}</h3>
                            <p class="text-xs text-gray-400">Komposisi {{ $femalePercent }}%</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    {{-- Gender Donut --}}
                    <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs flex flex-col justify-between space-y-6">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Distribusi Jenis Kelamin</h4>
                            <p class="text-xs text-gray-400">Komposisi jenis kelamin warga kemasyarakatan</p>
                        </div>

                        <div class="space-y-6 flex flex-col items-center">
                            <div style="background: conic-gradient(#059669 0% {{ $malePercent }}%, #ec4899 {{ $malePercent }}% 100%);"
                                 class="w-36 h-36 rounded-full flex items-center justify-center shadow-xs">
                                <div class="w-26 h-26 bg-white rounded-full flex flex-col items-center justify-center text-center p-2">
                                    <span class="text-xl font-black text-emerald-950 tracking-tight leading-tight">{{ number_format($totalPop, 0, ',', '.') }}</span>
                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Total Jiwa</span>
                                </div>
                            </div>

                            <div class="w-full space-y-3">
                                <div class="flex justify-between items-center text-xs px-1">
                                    <div class="flex items-center space-x-1.5">
                                        <span class="h-3 w-3 rounded-full bg-emerald-600 inline-block shrink-0"></span>
                                        <span class="font-semibold text-gray-600">Laki-Laki ({{ $malePercent }}%)</span>
                                    </div>
                                    <div class="flex items-center space-x-1.5">
                                        <span class="h-3 w-3 rounded-full bg-pink-500 inline-block shrink-0"></span>
                                        <span class="font-semibold text-gray-600">Perempuan ({{ $femalePercent }}%)</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-emerald-50 border border-emerald-100 p-2.5 rounded-xl text-center">
                                        <span class="block text-emerald-950 font-extrabold text-base">{{ number_format($maleCount, 0, ',', '.') }}</span>
                                        <span class="text-[9px] uppercase tracking-wider font-bold text-emerald-700">Laki-Laki</span>
                                    </div>
                                    <div class="bg-pink-50 border border-pink-100 p-2.5 rounded-xl text-center">
                                        <span class="block text-pink-950 font-extrabold text-base">{{ number_format($femaleCount, 0, ',', '.') }}</span>
                                        <span class="text-[9px] uppercase tracking-wider font-bold text-pink-700">Perempuan</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 text-center text-xs text-gray-400 border-t border-gray-50 italic">
                            Rasio gender: {{ $malePercent }}% Laki-Laki berbanding {{ $femalePercent }}% Perempuan ({{ number_format($totalPop / max(1, $totalKK), 1) }} jiwa/KK).
                        </div>
                    </div>

                    {{-- Age Groups --}}
                    <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs flex flex-col justify-between space-y-6">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Distribusi Berdasarkan Usia</h4>
                            <p class="text-xs text-gray-400">Pembagian tingkat fase umur kependudukan</p>
                        </div>

                        <div class="space-y-4">
                            @foreach($ageGroups as $age)
                                @php $pct = min(100, (int) round((($age['value'] ?? 0) / $totalPop) * 100)); @endphp
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold text-gray-700">
                                        <span>{{ $age['name'] }}</span>
                                        <span>{{ number_format($age['value'], 0, ',', '.') }} Jiwa ({{ $pct }}%)</span>
                                    </div>
                                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                        <div style="width: {{ $pct }}%" class="bg-emerald-500 h-full rounded-full"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2 text-[11px] text-gray-400 border-t border-gray-100 leading-snug">
                            @if($topAgeGroup)
                                Kelompok usia terbanyak saat ini adalah <strong>{{ $topAgeGroup['name'] }}</strong> sebanyak {{ number_format($topAgeGroup['value'], 0, ',', '.') }} jiwa ({{ (int) round(($topAgeGroup['value'] / $totalPop) * 100) }}%).
                            @else
                                Data kelompok usia belum tersedia.
                            @endif
                        </div>
                    </div>

                    {{-- Religions --}}
                    <div class="lg:col-span-4 bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs flex flex-col justify-between space-y-6">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Distribusi Berdasarkan Agama</h4>
                            <p class="text-xs text-gray-400">Keberagaman religi dan keyakinan spiritual warga</p>
                        </div>

                        <div class="space-y-4">
                            @foreach($religions as $idx => $rel)
                                @php
                                    $rawPct = (int) round((($rel['value'] ?? 0) / $totalPop) * 100);
                                    $pctLabel = $rawPct > 0 ? $rawPct : '< 1';
                                    $barWidth = min(100, max(1, $rawPct));
                                    $color = $relColors[$idx % count($relColors)];
                                @endphp
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs font-semibold text-gray-700">
                                        <span class="flex items-center space-x-2">
                                            <span class="inline-block h-2.5 w-2.5 rounded-full {{ $color }}"></span>
                                            <span>{{ $rel['name'] }}</span>
                                        </span>
                                        <span>{{ number_format($rel['value'], 0, ',', '.') }} Jiwa ({{ $pctLabel }}%)</span>
                                    </div>
                                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                        <div style="width: {{ $barWidth }}%" class="h-full rounded-full {{ $color }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2 text-[11px] text-gray-400 border-t border-gray-100 leading-snug">
                            @if($topReligion)
                                Tercatat {{ $religions->count() }} pemeluk agama berbeda dengan mayoritas beragama <strong>{{ $topReligion['name'] }}</strong> ({{ (int) round(($topReligion['value'] / $totalPop) * 100) }}%).
                            @else
                                Data distribusi agama belum tersedia.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- SOSIAL EKONOMI --}}
        @if($sub === 'sosial-ekonomi')
            <div class="space-y-8 animate-fade-in" id="monografi-sosial-ekonomi">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Persebaran Penduduk per Dusun</h4>
                            <p class="text-xs text-gray-400">Distribusi {{ count($sosialEkonomi['dusunDistribution'] ?? []) }} wilayah administrasi dusun</p>
                        </div>
                        <div class="space-y-3.5">
                            @foreach($sosialEkonomi['dusunDistribution'] ?? [] as $dusun)
                                @php $pct = min(100, (int) round((($dusun['populasi'] ?? 0) / $totalPop) * 100)); @endphp
                                <div class="p-3.5 bg-gray-50 rounded-xl border border-gray-100 space-y-2">
                                    <div class="flex justify-between items-center text-xs font-bold text-emerald-950">
                                        <span>{{ $dusun['name'] }}</span>
                                        <span>{{ $pct }}% Populasi</span>
                                    </div>
                                    <div class="flex justify-between items-center text-xs text-gray-500">
                                        <span>{{ number_format($dusun['populasi'], 0, ',', '.') }} Jiwa</span>
                                        <span>{{ number_format($dusun['kk'], 0, ',', '.') }} Kepala Keluarga</span>
                                    </div>
                                    <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                        <div style="width: {{ $pct }}%" class="bg-emerald-600 h-full"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Distribusi Pekerjaan Utama</h4>
                            <p class="text-xs text-gray-400">Profesi penopang mata pencaharian warga</p>
                        </div>
                        <div class="space-y-3.5">
                            @foreach($sosialEkonomi['jobDistribution'] ?? [] as $job)
                                @php $pct = min(100, (int) round((($job['value'] ?? 0) / $totalPop) * 100)); @endphp
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs text-gray-700 font-semibold">
                                        <span>{{ $job['name'] }}</span>
                                        <span>{{ number_format($job['value'], 0, ',', '.') }} Orang ({{ $pct }}%)</span>
                                    </div>
                                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                        <div style="width: {{ $pct }}%" class="bg-emerald-600 h-full rounded-full"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <div>
                            <h4 class="font-bold text-gray-900 tracking-tight text-lg">Distribusi Tingkat Pendidikan</h4>
                            <p class="text-xs text-gray-400">Tingkat akademis lulusan/sekolah masyarakat</p>
                        </div>
                        <div class="space-y-3.5">
                            @foreach($sosialEkonomi['educationDistribution'] ?? [] as $edu)
                                @php $pct = min(100, (int) round((($edu['value'] ?? 0) / $totalPop) * 100)); @endphp
                                <div class="space-y-1">
                                    <div class="flex justify-between text-xs text-gray-700 font-semibold">
                                        <span>{{ $edu['name'] }}</span>
                                        <span>{{ number_format($edu['value'], 0, ',', '.') }} Orang ({{ $pct }}%)</span>
                                    </div>
                                    <div class="h-2 w-full bg-gray-100 rounded-full overflow-hidden">
                                        <div style="width: {{ $pct }}%" class="bg-amber-500 h-full rounded-full"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                    <h4 class="font-bold text-gray-900 tracking-tight text-lg">Jumlah Prasarana &amp; Tenaga Kesehatan Terdaftar</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                        @foreach($sosialEkonomi['healthWorkers'] ?? [] as $worker)
                            <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-100 flex flex-col justify-between h-36">
                                <span class="text-xs font-bold text-emerald-800 uppercase tracking-wide">{{ $worker['role'] }}</span>
                                <div class="space-y-1">
                                    <span class="text-3xl font-extrabold text-emerald-950 block">{{ $worker['count'] }} Orang</span>
                                    <span class="text-[11px] text-gray-500 block font-medium">{{ $worker['status'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- PRASARANA --}}
        @if($sub === 'prasarana')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 animate-fade-in" id="monografi-prasarana">
                <div class="lg:col-span-6 space-y-8">
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-6">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <div>
                                <h4 class="font-bold text-gray-900 tracking-tight text-lg">Informasi Luas Wilayah</h4>
                                <p class="text-xs text-gray-400">Total wilayah administrasi: <strong>{{ $saranaPrasarana['areaSize'] ?? '412,5 Hektar' }}</strong></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach($saranaPrasarana['areaUsage'] ?? [] as $usage)
                                <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl">
                                    <span class="block text-xs font-semibold text-gray-500">{{ $usage['type'] }}</span>
                                    <span class="block text-xl font-extrabold text-emerald-950 mt-1">{{ $usage['size'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <h4 class="font-bold text-gray-900 tracking-tight text-lg border-b border-gray-100 pb-3">Sarana &amp; Prasarana Pendidikan</h4>
                        <div class="space-y-3.5">
                            @foreach($saranaPrasarana['schools'] ?? [] as $school)
                                <div class="flex justify-between items-center p-3.5 bg-gray-50 rounded-xl">
                                    <div>
                                        <span class="font-extrabold text-gray-900 text-sm block">{{ $school['name'] }}</span>
                                        <span class="text-xs text-gray-500 block font-medium">{{ $school['type'] }}</span>
                                    </div>
                                    <span class="flex items-center justify-center h-8 px-3 bg-emerald-600 text-white rounded-lg text-xs font-bold">{{ $school['qty'] }} Unit</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-8">
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <h4 class="font-bold text-gray-900 tracking-tight text-lg border-b border-gray-100 pb-3">Prasarana &amp; Layanan Kesehatan</h4>
                        <div class="space-y-3.5">
                            @foreach($saranaPrasarana['healthFacilities'] ?? [] as $fac)
                                <div class="flex justify-between items-center p-3.5 bg-gray-50 rounded-xl">
                                    <div>
                                        <span class="font-extrabold text-gray-900 text-sm block">{{ $fac['name'] }}</span>
                                        <span class="text-xs text-gray-500 block font-medium">{{ $fac['type'] }}</span>
                                    </div>
                                    <span class="flex items-center justify-center h-8 px-3 bg-amber-500 text-white rounded-lg text-xs font-bold">{{ $fac['qty'] }} Unit</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-xs space-y-5">
                        <h4 class="font-bold text-gray-900 tracking-tight text-lg border-b border-gray-100 pb-3">Prasarana Kebudayaan &amp; Utilitas Desa</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($saranaPrasarana['publicFacilities'] ?? [] as $pub)
                                <details class="group p-4 border rounded-xl bg-gray-50 open:bg-emerald-50 border-gray-100 open:border-emerald-200 transition-all cursor-pointer">
                                    <summary class="list-none space-y-1.5">
                                        <div class="flex justify-between items-center">
                                            <span class="text-[10px] uppercase font-bold text-emerald-600">{{ $pub['category'] }}</span>
                                            <span class="text-[10px] font-bold text-gray-400 group-open:text-emerald-600 group-open:rotate-180 transition-transform">&#9660;</span>
                                        </div>
                                        <h5 class="font-bold text-xs sm:text-sm text-gray-900 group-open:text-emerald-800">{{ $pub['name'] }}</h5>
                                        <p class="text-[11px] leading-relaxed text-gray-500">{{ $pub['desc'] }}</p>
                                    </summary>
                                    <div class="pt-2 mt-2 border-t border-emerald-100 space-y-1 text-[11px]">
                                        <div class="text-emerald-700 font-semibold">&bull; Status: {{ $pub['status'] ?? 'Tercatat dalam inventaris desa' }}</div>
                                        <div class="text-gray-500">&bull; Wilayah: {{ $siteSettings['village_name'] }}, {{ $siteSettings['district_name'] }}</div>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
