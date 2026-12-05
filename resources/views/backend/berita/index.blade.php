@extends('backend.layouts.app')

@section('title', 'Kelola Berita — Admin Desa Rejosari')
@section('heading', 'Kelola Berita Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Berita ({{ $beritas->total() }})</h2>
        <a href="{{ route('admin.berita.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
            + Tambah Berita
        </a>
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
                @foreach($beritas as $berita)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800 max-w-md">
                            <div class="flex items-center gap-3">
                                <img src="{{ $berita->image }}" alt="" class="w-12 h-9 rounded-lg object-cover shrink-0 bg-gray-100" />
                                <span class="line-clamp-1">{{ $berita->title }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $berita->category }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $berita->published_date }}</td>
                        <td class="px-4 py-3">{{ $berita->views }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.berita.edit', $berita) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $beritas->links() }}</div>
</div>
@endsection
