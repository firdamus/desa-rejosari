@extends('backend.layouts.app')

@section('title', ($pejabat->exists ? 'Edit' : 'Tambah') . ' Pejabat — Admin')
@section('heading', $pejabat->exists ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa')

@section('content')
<form action="{{ $pejabat->exists ? route('admin.pejabat.update', $pejabat) : route('admin.pejabat.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($pejabat->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
            <input type="text" name="name" required value="{{ old('name', $pejabat->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jabatan</label>
            <input type="text" name="position" required value="{{ old('position', $pejabat->position) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kelompok</label>
            <select name="type" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white">
                @foreach(['Pimpinan', 'Kasi / Kaur', 'Kepala Dusun', 'Staf'] as $t)
                    <option value="{{ $t }}" @selected(old('type', $pejabat->type) === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Masa Jabatan</label>
            <input type="text" name="period" value="{{ old('period', $pejabat->period ?? '2021 – 2029') }}" placeholder="2021 – 2029" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kontak</label>
            <input type="text" name="contact" value="{{ old('contact', $pejabat->contact) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $pejabat->sort_order ?? 0) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $pejabat->email) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Profil &amp; Tugas Pokok</label>
        <textarea name="profile" rows="4" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('profile', $pejabat->profile) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kutipan / Motto Pengabdian (Opsional)</label>
        <textarea name="quote" rows="2" placeholder="Tulis kutipan singkat pejabat ini..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('quote', $pejabat->quote) }}</textarea>
    </div>

    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Foto Pejabat</label>
        <img id="pejabat-img-preview" src="{{ old('image', $pejabat->image) ?: '/images/avatars/pejabat-default.svg' }}" alt="Preview" class="h-32 w-28 object-cover object-top rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Foto</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="pejabat-img-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL / Path Foto</label>
                <input type="text" name="image" value="{{ old('image', $pejabat->image) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.pejabat.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
