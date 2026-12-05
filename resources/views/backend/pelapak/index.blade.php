@extends('backend.layouts.app')

@section('title', 'Kelola Pelapak UMKM — Admin')
@section('heading', 'Kelola Pelapak UMKM Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Pelapak UMKM ({{ $pelapaks->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.pelapak.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / alamat / WA..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Cari</button>
            </form>
            <a href="{{ route('admin.pelapak.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Pelapak</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Pelapak</th>
                    <th class="px-4 py-3">WhatsApp</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pelapaks as $pel)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $pel->avatar }}" alt="" class="w-10 h-10 rounded-xl object-cover bg-gray-100 shrink-0" />
                                <span class="font-bold text-gray-900">{{ $pel->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-gray-600">{{ $pel->phone }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $pel->address }}</td>
                        <td class="px-4 py-3 font-bold">{{ $pel->products_count }} produk</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.pelapak.edit', $pel) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.pelapak.destroy', $pel) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelapak beserta semua produknya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada pelapak UMKM ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pelapaks->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $pelapaks->links() }}</div>
    @endif
</div>
@endsection
