@extends('backend.layouts.app')

@section('title', ($product->exists ? 'Edit' : 'Tambah') . ' Produk — Admin')
@section('heading', $product->exists ? 'Edit Produk Lapak Desa' : 'Tambah Produk Lapak Desa')

@section('content')
@if($pelapaks->isEmpty())
    <div class="bg-amber-50 border border-amber-300 text-amber-900 rounded-2xl p-6 max-w-2xl space-y-3">
        <h3 class="font-extrabold text-sm">Belum Ada Pelapak UMKM Terdaftar</h3>
        <p class="text-xs leading-relaxed">Anda perlu menambahkan minimal satu Pelapak UMKM terlebih dahulu sebelum dapat menambahkan produk ke Lapak Desa.</p>
        <a href="{{ route('admin.pelapak.create') }}" class="inline-flex items-center px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
            + Tambah Pelapak UMKM Sekarang
        </a>
    </div>
@else
<form action="{{ $product->exists ? route('admin.produk.update', $product) : route('admin.produk.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $product->exists ? 'Perbarui Produk UMKM' : 'Tambah Produk Lapak Desa' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Produk yang berstatus Ready langsung dapat dipesan warga melalui WhatsApp pelapak.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Produk</label>
        <input type="text" name="name" required value="{{ old('name', $product->name) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Pelapak UMKM</label>
            <select name="pelapak_id" required class="w-full px-4 py-2.5 rounded-xl text-sm">
                @foreach($pelapaks as $pel)
                    <option value="{{ $pel->id }}" @selected(old('pelapak_id', $product->pelapak_id) == $pel->id)>{{ $pel->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kategori</label>
            <input type="text" name="category" required value="{{ old('category', $product->category ?? 'Pertanian & Sembako') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Harga (Rp)</label>
            <input type="number" name="price" required min="0" value="{{ old('price', $product->price ?? 10000) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Satuan (kg, pcs, pax, dll)</label>
            <input type="text" name="unit" required value="{{ old('unit', $product->unit ?? 'pcs') }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Deskripsi Produk</label>
        <textarea name="description" rows="4" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <img id="produk-img-preview" src="{{ old('image', $product->image) ?: '/images/lapak.jpg' }}" alt="Preview" class="h-28 w-full sm:w-44 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Foto Produk UMKM</span>
                <span class="text-slate-500 block leading-relaxed">Unggah foto produk yang jelas agar menarik perhatian pembeli di Lapak Desa.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Gambar Produk</label>
                <input type="file" name="image_file" accept="image/*" data-preview-target="produk-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL / Path Gambar</label>
                <input type="text" name="image" value="{{ old('image', $product->image) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <input type="hidden" name="is_available" value="0">
    <label class="flex items-center gap-2.5 text-xs text-slate-700 font-bold select-none cursor-pointer">
        <input type="checkbox" name="is_available" value="1" @checked((bool) old('is_available', $product->exists ? $product->is_available : true))>
        <span>Stok Tersedia (Ready)</span>
    </label>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Produk</button>
        <a href="{{ route('admin.produk.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endif
@endsection
