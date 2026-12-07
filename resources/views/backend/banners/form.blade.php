@extends('backend.layouts.app')

@section('title', ($banner->exists ? 'Edit' : 'Tambah') . ' Info Terkini — Admin')
@section('heading', $banner->exists ? 'Edit Info Terkini' : 'Tambah Info Terkini')

@section('content')
<form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($banner->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $banner->exists ? 'Perbarui Info Terkini' : 'Tambah Info Terkini Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Informasi sorotan program dan kegiatan pembangunan yang ditampilkan pada Beranda.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Judul</label>
        <input type="text" name="title" required value="{{ old('title', $banner->title) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tag Label</label>
            <input type="text" name="tag" required value="{{ old('tag', $banner->tag ?? 'PEMBANGUNAN') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tanggal Rilis</label>
            <input type="text" name="release_date" required value="{{ old('release_date', $banner->release_date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Ringkasan Singkat</label>
        <textarea name="description" rows="3" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('description', $banner->description) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Isi Lengkap Info Terkini (Opsional)</label>
        <textarea name="content" rows="5" placeholder="Tulis penjelasan lengkap info terkini..." class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('content', $banner->content) }}</textarea>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img id="banner-img-preview" src="{{ old('image', $banner->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-28 w-full sm:w-44 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Gambar Info Terkini</span>
                <span class="text-slate-500 block leading-relaxed">Unggah gambar baru atau masukkan path/URL gambar yang sudah tersedia.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Gambar</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="banner-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $banner->image) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <input type="hidden" name="is_featured" value="0">
    <label class="flex items-center gap-2.5 text-xs text-slate-700 font-bold select-none cursor-pointer">
        <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $banner->is_featured))>
        <span>Tampilkan sebagai Info Utama (Featured)</span>
    </label>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
