@extends('backend.layouts.app')

@section('title', ($slide->exists ? 'Edit' : 'Tambah') . ' Hero Slide — Admin')
@section('heading', $slide->exists ? 'Edit Hero Slide Beranda' : 'Tambah Hero Slide Beranda')

@section('content')
<form action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($slide->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Judul Slide</label>
            <input type="text" name="title" required value="{{ old('title', $slide->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tag Label</label>
            <input type="text" name="tag" required value="{{ old('tag', $slide->tag ?? 'INFO DESA') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Subjudul Singkat</label>
        <textarea name="subtitle" rows="3" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('subtitle', $slide->subtitle) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tautan Tujuan</label>
            <input type="text" name="link_url" required value="{{ old('link_url', $slide->link_url ?? '/berita') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Teks Tombol</label>
            <input type="text" name="link_label" required value="{{ old('link_label', $slide->link_label ?? 'Baca Selengkapnya') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Urutan Tampil</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $slide->sort_order ?? 1) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Gambar Slide</label>
        <img id="slide-image-preview" src="{{ old('image', $slide->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview Slide" class="h-40 w-full sm:w-72 object-cover rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Gambar</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="slide-image-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Atau URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $slide->image) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>

    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2 text-xs text-gray-700 font-semibold">
        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $slide->exists ? $slide->is_active : true))>
        <span>Aktifkan Slide di Beranda</span>
    </label>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Slide</button>
        <a href="{{ route('admin.hero-slides.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
