@extends('backend.layouts.app')

@section('title', 'Kelola Agenda Kegiatan — Admin')
@section('heading', 'Kelola Agenda Kegiatan Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Agenda Kegiatan ({{ $kegiatans->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kegiatan / lokasi..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="status" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Status</option>
                    @foreach(['Akan Datang', 'Sedang Berlangsung', 'Selesai'] as $st)
                        <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.kegiatan.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Agenda</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Kegiatan</th>
                    <th class="px-4 py-3">Jadwal</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kegiatans as $keg)
                    <tr>
                        <td class="px-4 py-3 font-bold text-gray-900 max-w-sm">
                            <span class="block line-clamp-1">{{ $keg->title }}</span>
                            <span class="text-[11px] font-normal text-gray-400">{{ $keg->organizer }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $keg->date }}<br><span class="text-[11px] text-gray-400">{{ $keg->time }}</span></td>
                        <td class="px-4 py-3 text-gray-600">{{ $keg->location }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">{{ $keg->status }}</span></td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.kegiatan.edit', $keg) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.kegiatan.destroy', $keg) }}" method="POST" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada agenda kegiatan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kegiatans->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $kegiatans->links() }}</div>
    @endif
</div>
@endsection
