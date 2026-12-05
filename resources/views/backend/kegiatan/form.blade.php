@extends('backend.layouts.app')

@section('title', ($kegiatan->exists ? 'Edit' : 'Tambah') . ' Kegiatan — Admin')
@section('heading', $kegiatan->exists ? 'Edit Agenda Kegiatan' : 'Tambah Agenda Kegiatan')

@section('content')
<form action="{{ $kegiatan->exists ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}"
      method="POST"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($kegiatan->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Kegiatan</label>
        <input type="text" name="title" required value="{{ old('title', $kegiatan->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal</label>
            <input type="text" name="date" required value="{{ old('date', $kegiatan->date ?? now()->translatedFormat('d F Y')) }}" placeholder="Contoh: 15 Juni 2026" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Waktu</label>
            <input type="text" name="time" required value="{{ old('time', $kegiatan->time ?? '09:00 - 12:00 WIB') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Status</label>
            <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white">
                @foreach(['Akan Datang', 'Sedang Berlangsung', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $kegiatan->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Lokasi</label>
            <input type="text" name="location" required value="{{ old('location', $kegiatan->location) }}" placeholder="Contoh: Aula Kantor Desa Rejosari" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Penyelenggara</label>
            <input type="text" name="organizer" required value="{{ old('organizer', $kegiatan->organizer) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>
    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Deskripsi</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('description', $kegiatan->description) }}</textarea>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.kegiatan.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
