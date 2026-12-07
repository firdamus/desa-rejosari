@extends('backend.layouts.app')

@section('title', ($berita->exists ? 'Edit' : 'Tambah') . ' Berita — Admin')
@section('heading', $berita->exists ? 'Edit Berita Desa' : 'Tambah Berita Desa')

@section('content')
@php
    $initialContent = old('content', $berita->content);
    $editorHtml = $initialContent && ! preg_match('/<(p|br|div|ul|ol|h[1-6]|strong|em|b|i)\b/i', $initialContent)
        ? collect(preg_split('/\R\R+/', $initialContent))->map(fn ($p) => '<p>'.nl2br(e($p)).'</p>')->implode('')
        : ($initialContent ?? '');
@endphp
<form action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($berita->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $berita->exists ? 'Perbarui Artikel Berita' : 'Publikasi Berita Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Lengkapi judul, kategori, isi berita, dan gambar sampul sebelum menyimpan.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Judul Berita</label>
        <input type="text" name="title" required value="{{ old('title', $berita->title) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kategori</label>
            <input type="text" name="category" required value="{{ old('category', $berita->category ?? 'Pembangunan') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Penulis</label>
            <input type="text" name="author" required value="{{ old('author', $berita->author ?? 'Admin Desa') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Tanggal Rilis</label>
            <input type="text" name="published_date" required value="{{ old('published_date', $berita->published_date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Ringkasan Singkat</label>
        <textarea name="description" rows="2" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('description', $berita->description) }}</textarea>
    </div>

    <div data-wysiwyg>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Isi Lengkap Berita (Editor Teks Kaya)</label>
        <div class="rounded-xl overflow-hidden bg-white">
            <div class="flex flex-wrap gap-1.5 p-2.5 bg-slate-50 text-xs">
                <button type="button" data-cmd="bold" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg font-bold hover:bg-emerald-50 cursor-pointer">B</button>
                <button type="button" data-cmd="italic" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg italic hover:bg-emerald-50 cursor-pointer">I</button>
                <button type="button" data-cmd="underline" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg underline hover:bg-emerald-50 cursor-pointer">U</button>
                <button type="button" data-cmd="formatBlock" data-val="H3" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg font-bold hover:bg-emerald-50 cursor-pointer">Judul</button>
                <button type="button" data-cmd="insertUnorderedList" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg hover:bg-emerald-50 cursor-pointer">&bull; Daftar</button>
                <button type="button" data-cmd="insertOrderedList" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg hover:bg-emerald-50 cursor-pointer">1. Daftar</button>
                <button type="button" data-cmd="removeFormat" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg text-slate-500 hover:bg-red-50 cursor-pointer">Bersihkan</button>
            </div>
            <div data-wysiwyg-editor contenteditable="true" class="min-h-[220px] p-4 text-sm text-slate-800 focus:outline-none space-y-2">{!! $editorHtml !!}</div>
        </div>
        <textarea name="content" data-wysiwyg-input required class="hidden">{{ $initialContent }}</textarea>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img id="berita-img-preview" src="{{ old('image', $berita->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-28 w-full sm:w-44 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Gambar Sampul Berita</span>
                <span class="text-slate-500 block leading-relaxed">Unggah foto baru (JPG/PNG/WEBP, maks 4MB) atau isi path/URL gambar di bawah ini.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Gambar (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="berita-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Atau URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $berita->image) }}" placeholder="/images/..." class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Berita</button>
        <a href="{{ route('admin.berita.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
