@extends('backend.layouts.app')

@section('title', 'Kelola Berita — Admin Desa Rejosari')
@section('heading', 'Kelola Berita Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Berita ({{ $beritas->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.berita.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul / penulis..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="category" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
                + Tambah Berita
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Views</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($beritas as $berita)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800 max-w-md">
                            <div class="flex items-center gap-3">
                                <img src="{{ $berita->image }}" alt="" class="w-12 h-9 rounded-lg object-cover shrink-0 bg-gray-100" />
                                <span class="line-clamp-1">{{ $berita->title }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $berita->category }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $berita->published_date }}</td>
                        <td class="px-4 py-3">{{ number_format($berita->views, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.berita.edit', $berita) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada berita ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($beritas->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $beritas->links() }}</div>
    @endif
</div>
@endsection
