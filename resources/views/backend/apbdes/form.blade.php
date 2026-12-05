@extends('backend.layouts.app')

@section('title', ($apbdes->exists ? 'Edit' : 'Tambah') . ' Pos APBDes — Admin')
@section('heading', $apbdes->exists ? 'Edit Pos Anggaran APBDes' : 'Tambah Pos Anggaran APBDes')

@section('content')
<form action="{{ $apbdes->exists ? route('admin.apbdes.update', $apbdes) : route('admin.apbdes.store') }}"
      method="POST"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($apbdes->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tahun Anggaran</label>
            <input type="number" name="tahun" min="2020" max="2040" required value="{{ old('tahun', $apbdes->tahun ?? date('Y')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori</label>
            <select name="kategori" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white">
                @foreach(['Pendapatan', 'Belanja', 'Pembiayaan'] as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $apbdes->kategori) === $kat)>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Urutan</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $apbdes->sort_order ?? 1) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Uraian Bidang / Sumber Dana</label>
        <input type="text" name="uraian" required value="{{ old('uraian', $apbdes->uraian) }}" placeholder="Contoh: Dana Desa (APBN)" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pagu Anggaran (Rp)</label>
            <input type="number" name="anggaran" min="0" required value="{{ old('anggaran', $apbdes->anggaran ?? 0) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Realisasi (Rp)</label>
            <input type="number" name="realisasi" min="0" required value="{{ old('realisasi', $apbdes->realisasi ?? 0) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keterangan (Opsional)</label>
        <textarea name="keterangan" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('keterangan', $apbdes->keterangan) }}</textarea>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan APBDes</button>
        <a href="{{ route('admin.apbdes.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
