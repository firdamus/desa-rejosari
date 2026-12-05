@extends('backend.layouts.app')

@section('title', ($galeri->exists ? 'Edit' : 'Tambah') . ' Foto Galeri — Admin')
@section('heading', $galeri->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<form action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($galeri->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Judul Foto</label>
        <input type="text" name="title" required value="{{ old('title', $galeri->title) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori</label>
            <select name="category" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white">
                @foreach(['Fasilitas', 'Pariwisata', 'Kegiatan', 'UMKM', 'Budaya', 'Kesehatan'] as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $galeri->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal</label>
            <input type="text" name="date" required value="{{ old('date', $galeri->date ?? now()->translatedFormat('d F Y')) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>
    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keterangan (Opsional)</label>
        <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('description', $galeri->description) }}</textarea>
    </div>
    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Foto Galeri</label>
        <img id="galeri-img-preview" src="{{ old('image', $galeri->image) ?: '/images/kantor-desa-rejosari-baru.jpg' }}" alt="Preview" class="h-36 w-full sm:w-64 object-cover rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Foto</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="galeri-img-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL / Path Foto</label>
                <input type="text" name="image" value="{{ old('image', $galeri->image) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.galeri.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
