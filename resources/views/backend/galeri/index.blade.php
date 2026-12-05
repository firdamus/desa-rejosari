@extends('backend.layouts.app')

@section('title', 'Kelola Galeri Foto — Admin')
@section('heading', 'Kelola Galeri & Dokumentasi')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Foto Galeri ({{ $galeris->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.galeri.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari foto..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="category" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach(['Fasilitas', 'Pariwisata', 'Kegiatan', 'UMKM', 'Budaya', 'Kesehatan'] as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.galeri.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Foto</a>
        </div>
    </div>
    <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($galeris as $g)
            <div class="border border-gray-100 rounded-xl overflow-hidden bg-slate-50/50">
                <img src="{{ $g->image }}" alt="{{ $g->title }}" class="w-full h-36 object-cover bg-gray-100" />
                <div class="p-3.5 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 font-bold rounded text-[10px]">{{ $g->category }}</span>
                        <span class="text-gray-400 text-[10px]">{{ $g->date }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900 line-clamp-1">{{ $g->title }}</h3>
                    <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
                        <a href="{{ route('admin.galeri.edit', $g) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-10 text-center text-xs text-gray-400">Tidak ada foto galeri ditemukan.</div>
        @endforelse
    </div>
    @if($galeris->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $galeris->links() }}</div>
    @endif
</div>
@endsection
