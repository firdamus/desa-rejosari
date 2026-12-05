@extends('backend.layouts.app')

@section('title', ($berita->exists ? 'Edit' : 'Tambah') . ' Berita — Admin')
@section('heading', $berita->exists ? 'Edit Berita Desa' : 'Tambah Berita Desa')

@section('content')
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

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Isi Lengkap Berita</label>
        <textarea name="content" rows="7" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('content', $berita->content) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Gambar (Opsional)</label>
            <input type="file" name="image_file" accept="image/*" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Atau URL / Path Gambar</label>
            <input type="text" name="image" value="{{ old('image', $berita->image) }}" placeholder="/images/..." class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Berita</button>
        <a href="{{ route('admin.berita.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
