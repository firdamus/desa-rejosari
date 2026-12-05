@extends('backend.layouts.app')

@section('title', ($pelapak->exists ? 'Edit' : 'Tambah') . ' Pelapak — Admin')
@section('heading', $pelapak->exists ? 'Edit Pelapak UMKM' : 'Tambah Pelapak UMKM')

@section('content')
<form action="{{ $pelapak->exists ? route('admin.pelapak.update', $pelapak) : route('admin.pelapak.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-gray-100 shadow-xs p-6 max-w-3xl space-y-4">
    @csrf
    @if($pelapak->exists) @method('PUT') @endif

    <div>
        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Pelapak / UMKM</label>
        <input type="text" name="name" required value="{{ old('name', $pelapak->name) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor WhatsApp (Format 628...)</label>
            <input type="text" name="phone" required value="{{ old('phone', $pelapak->phone) }}" placeholder="6281234567890" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alamat</label>
            <input type="text" name="address" required value="{{ old('address', $pelapak->address) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Upload Avatar</label>
            <input type="file" name="avatar_file" accept="image/*" class="w-full text-xs border border-gray-200 rounded-xl p-2" />
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">URL Avatar</label>
            <input type="text" name="avatar" value="{{ old('avatar', $pelapak->avatar) }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm" />
        </div>
    </div>
    <div class="flex gap-3 pt-2">
        <button type="submit" class="px-5 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-xs cursor-pointer">Simpan</button>
        <a href="{{ route('admin.pelapak.index') }}" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl text-xs">Batal</a>
    </div>
</form>
@endsection
