@extends('backend.layouts.app')

@section('title', 'Kelola Data Monografi Lengkap — Admin')
@section('heading', 'Kelola Data Monografi Desa Lengkap')

@section('content')
<form action="{{ route('admin.monografi.update') }}" method="POST" class="space-y-6" id="monografi-form">
    @csrf @method('PUT')

    {{-- 1. RINGKASAN KEPENDUDUKAN --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-6">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">1</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Data Kependudukan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan Jumlah Laki-Laki + Perempuan sama dengan Total Penduduk.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Total Penduduk</label>
                <input type="number" id="m-total-pop" name="totalPopulation" min="0" required value="{{ old('totalPopulation', $kependudukan['totalPopulation'] ?? 4824) }}" class="w-full px-3.5 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Total KK</label>
                <input type="number" name="totalKK" min="0" required value="{{ old('totalKK', $kependudukan['totalKK'] ?? 1248) }}" class="w-full px-3.5 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Laki-Laki</label>
                <input type="number" id="m-male" name="maleCount" min="0" required value="{{ old('maleCount', $kependudukan['maleCount'] ?? 2450) }}" class="w-full px-3.5 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Perempuan</label>
                <input type="number" id="m-female" name="femaleCount" min="0" required value="{{ old('femaleCount', $kependudukan['femaleCount'] ?? 2374) }}" class="w-full px-3.5 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Luas Wilayah</label>
                <input type="text" name="areaSize" required value="{{ old('areaSize', $sarana['areaSize'] ?? '412,5 Hektar') }}" class="w-full px-3.5 py-2.5 rounded-xl text-sm" />
            </div>
        </div>
        <div id="pop-sync-hint" class="text-xs px-4 py-2.5 rounded-xl border font-semibold"></div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-1">
            {{-- Kelompok Usia --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Kelompok Usia</h3>
                    <button type="button" data-add-row="ageGroups" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-ageGroups" class="space-y-2.5">
                    @foreach(old('ageGroups', $kependudukan['ageGroups'] ?? []) as $i => $row)
                        <div class="flex gap-2 items-center mono-row">
                            <input type="text" name="ageGroups[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Kelompok usia" class="flex-1 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="ageGroups[{{ $i }}][value]" value="{{ $row['value'] ?? 0 }}" min="0" placeholder="Jumlah" class="w-28 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Agama --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Distribusi Agama</h3>
                    <button type="button" data-add-row="religions" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-religions" class="space-y-2.5">
                    @foreach(old('religions', $kependudukan['religions'] ?? []) as $i => $row)
                        <div class="flex gap-2 items-center mono-row">
                            <input type="text" name="religions[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Agama" class="flex-1 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="religions[{{ $i }}][value]" value="{{ $row['value'] ?? 0 }}" min="0" placeholder="Jumlah" class="w-28 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. SOSIAL EKONOMI & PERSEBARAN DUSUN --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-6">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">2</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Sosial Ekonomi &amp; Persebaran Dusun</h2>
                <p class="text-xs text-slate-500 mt-0.5">Data sebaran penduduk per dusun, pekerjaan, pendidikan, dan tenaga kesehatan.</p>
            </div>
        </div>

        {{-- Dusun --}}
        <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Persebaran Penduduk per Dusun</h3>
                <button type="button" data-add-row="dusunDistribution" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Dusun</button>
            </div>
            <div class="hidden sm:grid grid-cols-12 gap-2.5 text-[10px] font-bold uppercase text-slate-500 px-1">
                <span class="col-span-5">Nama Dusun</span>
                <span class="col-span-3">Jumlah Jiwa</span>
                <span class="col-span-3">Jumlah KK</span>
                <span class="col-span-1 text-center">Hapus</span>
            </div>
            <div id="rows-dusunDistribution" class="space-y-2.5">
                @foreach(old('dusunDistribution', $sosialEkonomi['dusunDistribution'] ?? []) as $i => $row)
                    <div class="grid grid-cols-12 gap-2.5 items-center mono-row">
                        <input type="text" name="dusunDistribution[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Nama Dusun" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs" />
                        <input type="number" name="dusunDistribution[{{ $i }}][populasi]" value="{{ $row['populasi'] ?? 0 }}" min="0" placeholder="Jiwa" class="col-span-5 sm:col-span-3 px-3 py-2 rounded-xl text-xs" />
                        <input type="number" name="dusunDistribution[{{ $i }}][kk]" value="{{ $row['kk'] ?? 0 }}" min="0" placeholder="KK" class="col-span-5 sm:col-span-3 px-3 py-2 rounded-xl text-xs" />
                        <button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Pekerjaan --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Distribusi Pekerjaan</h3>
                    <button type="button" data-add-row="jobDistribution" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-jobDistribution" class="space-y-2.5">
                    @foreach(old('jobDistribution', $sosialEkonomi['jobDistribution'] ?? []) as $i => $row)
                        <div class="flex gap-2 items-center mono-row">
                            <input type="text" name="jobDistribution[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Jenis Pekerjaan" class="flex-1 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="jobDistribution[{{ $i }}][value]" value="{{ $row['value'] ?? 0 }}" min="0" placeholder="Jumlah" class="w-28 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pendidikan --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Tingkat Pendidikan</h3>
                    <button type="button" data-add-row="educationDistribution" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-educationDistribution" class="space-y-2.5">
                    @foreach(old('educationDistribution', $sosialEkonomi['educationDistribution'] ?? []) as $i => $row)
                        <div class="flex gap-2 items-center mono-row">
                            <input type="text" name="educationDistribution[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Jenjang Pendidikan" class="flex-1 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="educationDistribution[{{ $i }}][value]" value="{{ $row['value'] ?? 0 }}" min="0" placeholder="Jumlah" class="w-28 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Tenaga Kesehatan --}}
        <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Tenaga Kesehatan Terdaftar</h3>
                <button type="button" data-add-row="healthWorkers" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
            </div>
            <div id="rows-healthWorkers" class="space-y-2.5">
                @foreach(old('healthWorkers', $sosialEkonomi['healthWorkers'] ?? []) as $i => $row)
                    <div class="grid grid-cols-12 gap-2.5 items-center mono-row">
                        <input type="text" name="healthWorkers[{{ $i }}][role]" value="{{ $row['role'] ?? '' }}" placeholder="Profesi" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs" />
                        <input type="number" name="healthWorkers[{{ $i }}][count]" value="{{ $row['count'] ?? 0 }}" min="0" placeholder="Orang" class="col-span-4 sm:col-span-2 px-3 py-2 rounded-xl text-xs" />
                        <input type="text" name="healthWorkers[{{ $i }}][status]" value="{{ $row['status'] ?? '' }}" placeholder="Keterangan Status" class="col-span-6 sm:col-span-4 px-3 py-2 rounded-xl text-xs" />
                        <button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. SARANA & PRASARANA --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-6">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">3</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Penggunaan Lahan, Pendidikan, Faskes &amp; Fasilitas Umum</h2>
                <p class="text-xs text-slate-500 mt-0.5">Inventarisasi luas lahan, fasilitas pendidikan, kesehatan, dan prasarana desa.</p>
            </div>
        </div>

        <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Penggunaan Lahan</h3>
                <button type="button" data-add-row="areaUsage" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
            </div>
            <div id="rows-areaUsage" class="space-y-2.5">
                @foreach(old('areaUsage', $sarana['areaUsage'] ?? []) as $i => $row)
                    <div class="flex gap-2 items-center mono-row">
                        <input type="text" name="areaUsage[{{ $i }}][type]" value="{{ $row['type'] ?? '' }}" placeholder="Jenis Lahan" class="flex-1 px-3 py-2 rounded-xl text-xs" />
                        <input type="text" name="areaUsage[{{ $i }}][size]" value="{{ $row['size'] ?? '' }}" placeholder="Luas (mis. 215 Ha)" class="w-40 px-3 py-2 rounded-xl text-xs" />
                        <button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Sekolah --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Sarana Pendidikan</h3>
                    <button type="button" data-add-row="schools" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-schools" class="space-y-2.5">
                    @foreach(old('schools', $sarana['schools'] ?? []) as $i => $row)
                        <div class="grid grid-cols-12 gap-2 items-center mono-row">
                            <input type="text" name="schools[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Nama Sekolah" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs" />
                            <input type="text" name="schools[{{ $i }}][type]" value="{{ $row['type'] ?? '' }}" placeholder="Jenjang" class="col-span-12 sm:col-span-4 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="schools[{{ $i }}][qty]" value="{{ $row['qty'] ?? 1 }}" min="0" placeholder="Unit" class="col-span-9 sm:col-span-2 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-3 sm:col-span-1 h-[42px] bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Faskes --}}
            <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Fasilitas Kesehatan</h3>
                    <button type="button" data-add-row="healthFacilities" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Baris</button>
                </div>
                <div id="rows-healthFacilities" class="space-y-2.5">
                    @foreach(old('healthFacilities', $sarana['healthFacilities'] ?? []) as $i => $row)
                        <div class="grid grid-cols-12 gap-2 items-center mono-row">
                            <input type="text" name="healthFacilities[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Nama Faskes" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs" />
                            <input type="text" name="healthFacilities[{{ $i }}][type]" value="{{ $row['type'] ?? '' }}" placeholder="Jenis Layanan" class="col-span-12 sm:col-span-4 px-3 py-2 rounded-xl text-xs" />
                            <input type="number" name="healthFacilities[{{ $i }}][qty]" value="{{ $row['qty'] ?? 1 }}" min="0" placeholder="Unit" class="col-span-9 sm:col-span-2 px-3 py-2 rounded-xl text-xs" />
                            <button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-3 sm:col-span-1 h-[42px] bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Fasilitas Umum --}}
        <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-slate-300 pb-2.5">
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wide">Fasilitas Umum &amp; Utilitas Desa</h3>
                <button type="button" data-add-row="publicFacilities" class="px-2.5 py-1 bg-emerald-50 border border-emerald-300 rounded-lg text-[11px] font-bold text-[#1a5c2a] hover:bg-emerald-100 cursor-pointer">+ Tambah Fasilitas</button>
            </div>
            <div id="rows-publicFacilities" class="space-y-2.5">
                @foreach(old('publicFacilities', $sarana['publicFacilities'] ?? []) as $i => $row)
                    <div class="grid grid-cols-12 gap-2 items-center mono-row">
                        <input type="text" name="publicFacilities[{{ $i }}][name]" value="{{ $row['name'] ?? '' }}" placeholder="Nama Fasilitas" class="col-span-12 sm:col-span-3 px-3 py-2 rounded-xl text-xs" />
                        <input type="text" name="publicFacilities[{{ $i }}][category]" value="{{ $row['category'] ?? '' }}" placeholder="Kategori" class="col-span-6 sm:col-span-2 px-3 py-2 rounded-xl text-xs" />
                        <input type="text" name="publicFacilities[{{ $i }}][desc]" value="{{ $row['desc'] ?? '' }}" placeholder="Deskripsi Singkat" class="col-span-12 sm:col-span-4 px-3 py-2 rounded-xl text-xs" />
                        <input type="text" name="publicFacilities[{{ $i }}][status]" value="{{ $row['status'] ?? 'Aktif & Beroperasi' }}" placeholder="Status" class="col-span-10 sm:col-span-2 px-3 py-2 rounded-xl text-xs" />
                        <button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-md transition-all cursor-pointer">
            Simpan Seluruh Data Monografi
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tot = document.getElementById('m-total-pop');
    const male = document.getElementById('m-male');
    const female = document.getElementById('m-female');
    const hint = document.getElementById('pop-sync-hint');

    function checkPopSync() {
        const t = parseInt(tot.value, 10) || 0;
        const m = parseInt(male.value, 10) || 0;
        const f = parseInt(female.value, 10) || 0;
        if (m + f === t) {
            hint.className = 'text-xs px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 font-semibold';
            hint.textContent = `Valid: Laki-Laki (${m}) + Perempuan (${f}) = ${t} jiwa.`;
        } else {
            hint.className = 'text-xs px-4 py-2.5 rounded-xl bg-red-50 border border-red-300 text-red-700 font-semibold';
            hint.textContent = `Perhatian: Laki-Laki (${m}) + Perempuan (${f}) = ${m + f}, belum sama dengan Total Penduduk (${t}).`;
        }
    }
    [tot, male, female].forEach((el) => el?.addEventListener('input', checkPopSync));
    checkPopSync();

    let rowUid = 500;
    const templates = {
        ageGroups: (i) => `<div class="flex gap-2 items-center mono-row"><input type="text" name="ageGroups[${i}][name]" placeholder="Kelompok usia" class="flex-1 px-3 py-2 rounded-xl text-xs"/><input type="number" name="ageGroups[${i}][value]" value="0" min="0" class="w-28 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button></div>`,
        religions: (i) => `<div class="flex gap-2 items-center mono-row"><input type="text" name="religions[${i}][name]" placeholder="Agama" class="flex-1 px-3 py-2 rounded-xl text-xs"/><input type="number" name="religions[${i}][value]" value="0" min="0" class="w-28 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button></div>`,
        dusunDistribution: (i) => `<div class="grid grid-cols-12 gap-2.5 items-center mono-row"><input type="text" name="dusunDistribution[${i}][name]" placeholder="Nama Dusun" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs"/><input type="number" name="dusunDistribution[${i}][populasi]" value="0" min="0" placeholder="Jiwa" class="col-span-5 sm:col-span-3 px-3 py-2 rounded-xl text-xs"/><input type="number" name="dusunDistribution[${i}][kk]" value="0" min="0" placeholder="KK" class="col-span-5 sm:col-span-3 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button></div>`,
        jobDistribution: (i) => `<div class="flex gap-2 items-center mono-row"><input type="text" name="jobDistribution[${i}][name]" placeholder="Jenis Pekerjaan" class="flex-1 px-3 py-2 rounded-xl text-xs"/><input type="number" name="jobDistribution[${i}][value]" value="0" min="0" class="w-28 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button></div>`,
        educationDistribution: (i) => `<div class="flex gap-2 items-center mono-row"><input type="text" name="educationDistribution[${i}][name]" placeholder="Jenjang Pendidikan" class="flex-1 px-3 py-2 rounded-xl text-xs"/><input type="number" name="educationDistribution[${i}][value]" value="0" min="0" class="w-28 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button></div>`,
        healthWorkers: (i) => `<div class="grid grid-cols-12 gap-2.5 items-center mono-row"><input type="text" name="healthWorkers[${i}][role]" placeholder="Profesi" class="col-span-12 sm:col-span-5 px-3 py-2 rounded-xl text-xs"/><input type="number" name="healthWorkers[${i}][count]" value="1" min="0" class="col-span-4 sm:col-span-2 px-3 py-2 rounded-xl text-xs"/><input type="text" name="healthWorkers[${i}][status]" value="Aktif" class="col-span-6 sm:col-span-4 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button></div>`,
        areaUsage: (i) => `<div class="flex gap-2 items-center mono-row"><input type="text" name="areaUsage[${i}][type]" placeholder="Jenis Lahan" class="flex-1 px-3 py-2 rounded-xl text-xs"/><input type="text" name="areaUsage[${i}][size]" placeholder="Luas" class="w-40 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="h-[42px] w-10 bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer shrink-0">&times;</button></div>`,
        schools: (i) => `<div class="grid grid-cols-12 gap-2 items-center mono-row"><input type="text" name="schools[${i}][name]" placeholder="Nama Sekolah" class="col-span-5 px-3 py-2 rounded-xl text-xs"/><input type="text" name="schools[${i}][type]" placeholder="Jenjang" class="col-span-4 px-3 py-2 rounded-xl text-xs"/><input type="number" name="schools[${i}][qty]" value="1" min="0" class="col-span-2 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-1 h-[42px] bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button></div>`,
        healthFacilities: (i) => `<div class="grid grid-cols-12 gap-2 items-center mono-row"><input type="text" name="healthFacilities[${i}][name]" placeholder="Nama Faskes" class="col-span-5 px-3 py-2 rounded-xl text-xs"/><input type="text" name="healthFacilities[${i}][type]" placeholder="Jenis Layanan" class="col-span-4 px-3 py-2 rounded-xl text-xs"/><input type="number" name="healthFacilities[${i}][qty]" value="1" min="0" class="col-span-2 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-1 h-[42px] bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button></div>`,
        publicFacilities: (i) => `<div class="grid grid-cols-12 gap-2 items-center mono-row"><input type="text" name="publicFacilities[${i}][name]" placeholder="Nama Fasilitas" class="col-span-12 sm:col-span-3 px-3 py-2 rounded-xl text-xs"/><input type="text" name="publicFacilities[${i}][category]" placeholder="Kategori" class="col-span-6 sm:col-span-2 px-3 py-2 rounded-xl text-xs"/><input type="text" name="publicFacilities[${i}][desc]" placeholder="Deskripsi" class="col-span-12 sm:col-span-4 px-3 py-2 rounded-xl text-xs"/><input type="text" name="publicFacilities[${i}][status]" value="Aktif & Beroperasi" class="col-span-10 sm:col-span-2 px-3 py-2 rounded-xl text-xs"/><button type="button" onclick="this.closest('.mono-row').remove()" class="col-span-2 sm:col-span-1 h-[42px] bg-red-50 border border-red-300 text-red-600 rounded-xl text-sm font-bold cursor-pointer">&times;</button></div>`,
    };

    document.querySelectorAll('[data-add-row]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-add-row');
            const container = document.getElementById('rows-' + key);
            if (container && templates[key]) {
                container.insertAdjacentHTML('beforeend', templates[key](rowUid++));
            }
        });
    });
});
</script>
@endsection
