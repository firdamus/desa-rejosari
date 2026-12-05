@extends('backend.layouts.app')

@section('title', 'Kelola Agenda Kegiatan — Admin')
@section('heading', 'Kelola Agenda & Kegiatan Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Agenda ({{ $kegiatans->total() }})</h2>
        <a href="{{ route('admin.kegiatan.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Kegiatan</a>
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
                @foreach($kegiatans as $k)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $k->title }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $k->date }}<br><span class="text-[10px]">{{ $k->time }}</span></td>
                        <td class="px-4 py-3 text-gray-600">{{ $k->location }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 bg-emerald-50 text-[#1a5c2a] rounded font-bold">{{ $k->status }}</span></td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.kegiatan.edit', $k) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.kegiatan.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $kegiatans->links() }}</div>
</div>
@endsection
