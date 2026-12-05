@extends('backend.layouts.app')

@section('title', 'Kelola Info Terkini — Admin')
@section('heading', 'Kelola Info Terkini (Banner)')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Info Terkini ({{ $banners->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.banners.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="tag" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Tag</option>
                    @foreach($tags as $t)
                        <option value="{{ $t }}" @selected($tag === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.banners.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Info</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Tag</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Utama</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($banners as $banner)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800 max-w-md">
                            <div class="flex items-center gap-3">
                                <img src="{{ $banner->image }}" alt="" class="w-12 h-9 rounded-lg object-cover shrink-0 bg-gray-100" />
                                <span class="line-clamp-1">{{ $banner->title }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">{{ $banner->tag }}</span></td>
                        <td class="px-4 py-3 text-gray-500">{{ $banner->release_date }}</td>
                        <td class="px-4 py-3">{{ $banner->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus info ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada info terkini ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($banners->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $banners->links() }}</div>
    @endif
</div>
@endsection
