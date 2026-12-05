@extends('backend.layouts.app')

@section('title', 'Edit Monografi — Admin')
@section('heading', 'Kelola Ringkasan Data Monografi')

@section('content')
<form action="{{ route('admin.monografi.update') }}" method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-2xl space-y-4">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Total Penduduk (Jiwa)</label>
            <input type="number" name="totalPopulation" required value="{{ old('totalPopulation', $kependudukan['totalPopulation'] ?? 4824) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Total Kepala Keluarga (KK)</label>
            <input type="number" name="totalKK" required value="{{ old('totalKK', $kependudukan['totalKK'] ?? 1248) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jumlah Laki-Laki</label>
            <input type="number" name="maleCount" required value="{{ old('maleCount', $kependudukan['maleCount'] ?? 2450) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jumlah Perempuan</label>
            <input type="number" name="femaleCount" required value="{{ old('femaleCount', $kependudukan['femaleCount'] ?? 2374) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Luas Wilayah</label>
        <input type="text" name="areaSize" required value="{{ old('areaSize', $sarana['areaSize'] ?? '412,5 Hektar') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div class="pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">
            Simpan Perubahan Monografi
        </button>
    </div>
</form>
@endsection
