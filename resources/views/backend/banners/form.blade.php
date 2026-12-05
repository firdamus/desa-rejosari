@extends('backend.layouts.app')

@section('title', ($banner->exists ? 'Edit' : 'Tambah') . ' Info Terkini — Admin')
@section('heading', $banner->exists ? 'Edit Info Terkini' : 'Tambah Info Terkini')

@section('content')
<form action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($banner->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Judul</label>
        <input type="text" name="title" required value="{{ old('title', $banner->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tag</label>
            <input type="text" name="tag" required value="{{ old('tag', $banner->tag ?? 'PEMBANGUNAN') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Rilis</label>
            <input type="text" name="release_date" required value="{{ old('release_date', $banner->release_date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>
    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Ringkasan Singkat</label>
        <textarea name="description" rows="3" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('description', $banner->description) }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Isi Lengkap Info Terkini (Opsional)</label>
        <textarea name="content" rows="5" placeholder="Tulis penjelasan lengkap info terkini..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('content', $banner->content) }}</textarea>
    </div>
    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Gambar</label>
        <img id="banner-img-preview" src="{{ old('image', $banner->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-36 w-full sm:w-64 object-cover rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Gambar</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="banner-img-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $banner->image) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>
    <input type="hidden" name="is_featured" value="0">
    <label class="flex items-center gap-2 text-xs text-gray-700 font-semibold">
        <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $banner->is_featured))>
        <span>Tampilkan sebagai Info Utama (Featured)</span>
    </label>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.banners.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
