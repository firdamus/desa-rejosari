@extends('backend.layouts.app')

@section('title', ($pejabat->exists ? 'Edit' : 'Tambah') . ' Pejabat — Admin')
@section('heading', $pejabat->exists ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa')

@section('content')
<form action="{{ $pejabat->exists ? route('admin.pejabat.update', $pejabat) : route('admin.pejabat.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($pejabat->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $pejabat->exists ? 'Perbarui Data Perangkat Desa' : 'Tambah Perangkat Desa Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Perubahan data perangkat desa otomatis memperbarui Bagan Struktur Organisasi publik.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" required value="{{ old('name', $pejabat->name) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Jabatan</label>
            <input type="text" name="position" required value="{{ old('position', $pejabat->position) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kelompok</label>
            <select name="type" class="w-full px-4 py-2.5 rounded-xl text-sm">
                @foreach(['Pimpinan', 'Kasi / Kaur', 'Kepala Dusun', 'Staf'] as $t)
                    <option value="{{ $t }}" @selected(old('type', $pejabat->type) === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Masa Jabatan</label>
            <input type="text" name="period" value="{{ old('period', $pejabat->period ?? '2021 – 2029') }}" placeholder="2021 – 2029" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kontak</label>
            <input type="text" name="contact" value="{{ old('contact', $pejabat->contact) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Urutan Tampil</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $pejabat->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email', $pejabat->email) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Profil &amp; Tugas Pokok</label>
        <textarea name="profile" rows="4" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('profile', $pejabat->profile) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kutipan / Motto Pengabdian (Opsional)</label>
        <textarea name="quote" rows="2" placeholder="Tulis kutipan singkat pejabat ini..." class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('quote', $pejabat->quote) }}</textarea>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex items-center gap-4">
            <img id="pejabat-img-preview" src="{{ old('image', $pejabat->image) ?: '/images/avatars/pejabat-default.svg' }}" alt="Preview" class="h-24 w-20 object-cover object-top rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Foto Perangkat Desa</span>
                <span class="text-slate-500 block leading-relaxed">Disarankan rasio potret (3:4) agar tampil proporsional di profil perangkat desa.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Foto</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="pejabat-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL / Path Foto</label>
                <input type="text" name="image" value="{{ old('image', $pejabat->image) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.pejabat.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
