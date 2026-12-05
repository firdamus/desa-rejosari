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
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($berita->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Judul Berita</label>
        <input type="text" name="title" required value="{{ old('title', $berita->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori</label>
            <input type="text" name="category" required value="{{ old('category', $berita->category ?? 'Pembangunan') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Penulis</label>
            <input type="text" name="author" required value="{{ old('author', $berita->author ?? 'Admin Desa') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Rilis</label>
            <input type="text" name="published_date" required value="{{ old('published_date', $berita->published_date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Ringkasan Singkat</label>
        <textarea name="description" rows="2" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('description', $berita->description) }}</textarea>
    </div>

    <div data-wysiwyg>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Isi Lengkap Berita (Editor Teks Kaya)</label>
        <div class="border border-gray-200 rounded-xl overflow-hidden">
            <div class="flex flex-wrap gap-1 p-2 bg-gray-50 border-b border-gray-200 text-xs">
                <button type="button" data-cmd="bold" class="px-2.5 py-1 bg-white border border-gray-200 rounded font-bold hover:bg-emerald-50 cursor-pointer">B</button>
                <button type="button" data-cmd="italic" class="px-2.5 py-1 bg-white border border-gray-200 rounded italic hover:bg-emerald-50 cursor-pointer">I</button>
                <button type="button" data-cmd="underline" class="px-2.5 py-1 bg-white border border-gray-200 rounded underline hover:bg-emerald-50 cursor-pointer">U</button>
                <button type="button" data-cmd="formatBlock" data-val="H3" class="px-2.5 py-1 bg-white border border-gray-200 rounded font-bold hover:bg-emerald-50 cursor-pointer">Judul</button>
                <button type="button" data-cmd="insertUnorderedList" class="px-2.5 py-1 bg-white border border-gray-200 rounded hover:bg-emerald-50 cursor-pointer">&bull; Daftar</button>
                <button type="button" data-cmd="insertOrderedList" class="px-2.5 py-1 bg-white border border-gray-200 rounded hover:bg-emerald-50 cursor-pointer">1. Daftar</button>
                <button type="button" data-cmd="removeFormat" class="px-2.5 py-1 bg-white border border-gray-200 rounded text-gray-500 hover:bg-red-50 cursor-pointer">Bersihkan</button>
            </div>
            <div data-wysiwyg-editor contenteditable="true" class="min-h-[200px] p-4 text-sm text-gray-800 focus:outline-none space-y-2 prose-content">{!! $editorHtml !!}</div>
        </div>
        <textarea name="content" data-wysiwyg-input required class="hidden">{{ $initialContent }}</textarea>
    </div>

    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Gambar Berita</label>
        <img id="berita-img-preview" src="{{ old('image', $berita->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-36 w-full sm:w-64 object-cover rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Gambar (Opsional)</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="berita-img-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Atau URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $berita->image) }}" placeholder="/images/..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Berita</button>
        <a href="{{ route('admin.berita.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
