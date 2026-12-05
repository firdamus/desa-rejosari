@extends('backend.layouts.app')

@section('title', ($product->exists ? 'Edit' : 'Tambah') . ' Produk — Admin')
@section('heading', $product->exists ? 'Edit Produk Lapak Desa' : 'Tambah Produk Lapak Desa')

@section('content')
@if($pelapaks->isEmpty())
    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-6 max-w-2xl space-y-3">
        <h3 class="font-extrabold text-sm">Belum Ada Pelapak UMKM Terdaftar</h3>
        <p class="text-xs leading-relaxed">Anda perlu menambahkan minimal satu Pelapak UMKM terlebih dahulu sebelum dapat menambahkan produk ke Lapak Desa.</p>
        <a href="{{ route('admin.pelapak.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
            + Tambah Pelapak UMKM Sekarang
        </a>
    </div>
@else
<form action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Produk</label>
        <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pelapak UMKM</label>
            <select name="pelapak_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white">
                @foreach($pelapaks as $pel)
                    <option value="{{ $pel->id }}" @selected(old('pelapak_id', $product->pelapak_id) == $pel->id)>{{ $pel->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kategori</label>
            <input type="text" name="category" required value="{{ old('category', $product->category ?? 'Pertanian & Sembako') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Harga (Rp)</label>
            <input type="number" name="price" required min="0" value="{{ old('price', $product->price ?? 10000) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Satuan (kg, pcs, pax, dll)</label>
            <input type="text" name="unit" required value="{{ old('unit', $product->unit ?? 'pcs') }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Deskripsi Produk</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700 uppercase">Preview &amp; Gambar Produk</label>
        <img id="produk-img-preview" src="{{ old('image', $product->image) ?: '/images/lapak.jpg' }}" alt="Preview" class="h-36 w-full sm:w-64 object-cover rounded-xl border border-gray-200 bg-gray-50" />
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Gambar Produk</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="produk-img-preview" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $product->image) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
            </div>
        </div>
    </div>

    <input type="hidden" name="is_available" value="0">
    <label class="flex items-center gap-2 text-xs text-gray-700 font-semibold">
        <input type="checkbox" name="is_available" value="1" @checked((bool) old('is_available', $product->exists ? $product->is_available : true))>
        <span>Stok Tersedia (Ready)</span>
    </label>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Produk</button>
        <a href="{{ route('admin.produk.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endif
@endsection
