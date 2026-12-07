@extends('backend.layouts.app')

@section('title', ($slide->exists ? 'Edit' : 'Tambah') . ' Hero Slide — Admin')
@section('heading', $slide->exists ? 'Edit Hero Slide Beranda' : 'Tambah Hero Slide Beranda')

@section('content')
<form action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($slide->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $slide->exists ? 'Perbarui Hero Slide' : 'Tambah Hero Slide Beranda' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Slider visual utama yang tampil di sisi kanan bagian Hero Beranda.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="sm:col-span-2">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Judul Slide</label>
            <input type="text" name="title" required value="{{ old('title', $slide->title) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tag Label</label>
            <input type="text" name="tag" required value="{{ old('tag', $slide->tag ?? 'INFO DESA') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Subjudul Singkat</label>
        <textarea name="subtitle" rows="3" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('subtitle', $slide->subtitle) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tautan Tujuan</label>
            <input type="text" name="link_url" required value="{{ old('link_url', $slide->link_url ?? '/berita') }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Teks Tombol</label>
            <input type="text" name="link_label" required value="{{ old('link_label', $slide->link_label ?? 'Baca Selengkapnya') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Urutan Tampil</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $slide->sort_order ?? 1) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img id="slide-image-preview" src="{{ old('image', $slide->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview Slide" class="h-28 w-full sm:w-44 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Gambar Latar Slide</span>
                <span class="text-slate-500 block leading-relaxed">Gunakan foto lanskap beresolusi baik untuk tampilan hero yang tajam.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Gambar</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="slide-image-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Atau URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $slide->image) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2.5 text-xs text-slate-700 font-bold select-none cursor-pointer">
        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $slide->exists ? $slide->is_active : true))>
        <span>Aktifkan Slide di Beranda</span>
    </label>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Slide</button>
        <a href="{{ route('admin.hero-slides.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
