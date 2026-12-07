@extends('backend.layouts.app')

@section('title', ($kegiatan->exists ? 'Edit' : 'Tambah') . ' Kegiatan — Admin')
@section('heading', $kegiatan->exists ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Kegiatan')

@section('content')
<form action="{{ $kegiatan->exists ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}"
      method="POST"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($kegiatan->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $kegiatan->exists ? 'Perbarui Agenda Kegiatan' : 'Tambah Agenda Kegiatan Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Jadwal agenda desa yang tampil pada halaman Beranda dan tab Kegiatan.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Kegiatan</label>
        <input type="text" name="title" required value="{{ old('title', $kegiatan->title) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tanggal</label>
            <input type="text" name="date" required value="{{ old('date', $kegiatan->date ?? now()->translatedFormat('d F Y')) }}" placeholder="Contoh: 15 Juni 2026" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Waktu</label>
            <input type="text" name="time" required value="{{ old('time', $kegiatan->time ?? '09:00 - 12:00 WIB') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Status</label>
            <select name="status" class="w-full px-4 py-2.5 rounded-xl text-sm">
                @foreach(['Akan Datang', 'Sedang Berlangsung', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $kegiatan->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Lokasi</label>
            <input type="text" name="location" required value="{{ old('location', $kegiatan->location) }}" placeholder="Contoh: Aula Kantor Desa Rejosari" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Penyelenggara</label>
            <input type="text" name="organizer" required value="{{ old('organizer', $kegiatan->organizer) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Deskripsi</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('description', $kegiatan->description) }}</textarea>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.kegiatan.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
