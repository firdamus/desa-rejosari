@extends('backend.layouts.app')

@section('title', ($pelapak->exists ? 'Edit' : 'Tambah') . ' Pelapak — Admin')
@section('heading', $pelapak->exists ? 'Edit Pelapak UMKM' : 'Tambah Pelapak UMKM')

@section('content')
<form action="{{ $pelapak->exists ? route('admin.pelapak.update', $pelapak) : route('admin.pelapak.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 max-w-4xl space-y-5">
    @csrf
    @if($pelapak->exists) @method('PUT') @endif

    <div class="border-b border-slate-300 pb-4">
        <h2 class="font-extrabold text-slate-900 text-base">{{ $pelapak->exists ? 'Perbarui Profil Pelapak UMKM' : 'Tambah Pelapak UMKM Baru' }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">Nomor WhatsApp otomatis dinormalisasi ke format internasional 62 agar tombol pesan WA berfungsi lancar.</p>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Pelapak / Toko UMKM</label>
        <input type="text" name="name" required value="{{ old('name', $pelapak->name) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nomor WhatsApp</label>
            <input type="text" name="phone" required value="{{ old('phone', $pelapak->phone) }}" placeholder="081234567890 atau 6281234567890" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Alamat di Desa Rejosari</label>
            <input type="text" name="address" required value="{{ old('address', $pelapak->address) }}" placeholder="Dusun 1 RT 02/RW 01, Desa Rejosari" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>
    </div>

    <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5 space-y-4">
        <div class="flex items-center gap-4">
            <img id="pelapak-img-preview" src="{{ old('avatar', $pelapak->avatar) ?: '/images/avatars/pelapak-1.svg' }}" alt="Preview" class="h-24 w-24 object-cover rounded-xl border border-slate-300 bg-white shrink-0" />
            <div class="text-xs space-y-1">
                <span class="font-extrabold text-slate-900 block">Foto Profil / Logo Toko</span>
                <span class="text-slate-500 block leading-relaxed">Ditampilkan pada daftar pelapak dan detail produk di Lapak Desa.</span>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Foto</label>
                <input type="file" name="avatar_file" accept="image/*" data-preview-target="pelapak-img-preview" class="w-full rounded-xl" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL / Path Foto</label>
                <input type="text" name="avatar" value="{{ old('avatar', $pelapak->avatar) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
        </div>
    </div>

    <div class="flex gap-3 pt-4 border-t border-slate-300">
        <button type="submit" class="px-6 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan Pelapak</button>
        <a href="{{ route('admin.pelapak.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
