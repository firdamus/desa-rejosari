@extends('backend.layouts.app')

@section('title', ($galeri->exists ? 'Edit' : 'Tambah') . ' Foto Galeri — Admin')
@section('heading', $galeri->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<form action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($galeri->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $galeri->exists ? 'Perbarui Dokumentasi Galeri' : 'Tambah Foto Dokumentasi Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Dokumentasi kegiatan, fasilitas, budaya, dan potensi desa.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Judul Foto</label>
        <input type="text" name="title" required value="{{ old('title', $galeri->title) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kategori</label>
            <select name="category" class="w-full px-4 py-2.5 rounded-xl text-sm">
                @foreach(['Fasilitas', 'Pariwisata', 'Kegiatan', 'UMKM', 'Budaya', 'Kesehatan'] as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $galeri->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tanggal</label>
            <input type="text" name="date" required value="{{ old('date', $galeri->date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Keterangan (Opsional)</label>
        <textarea name="description" rows="3" class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('description', $galeri->description) }}</textarea>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img id="galeri-img-preview" src="{{ old('image', $galeri->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-28 w-full sm:w-44 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Berkas Foto Galeri</span>
                <span class="text-slate-500 block leading-relaxed">Unggah foto beresolusi baik agar tajam saat dibuka pada mode Lightbox.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Foto</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="galeri-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL / Path Foto</label>
                <input type="text" name="image" value="{{ old('image', $galeri->image) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.galeri.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
