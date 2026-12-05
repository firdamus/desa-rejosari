@extends('backend.layouts.app')

@section('title', 'Kelola Perangkat Desa — Admin')
@section('heading', 'Kelola Perangkat Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Perangkat Desa ({{ $pejabats->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.pejabat.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama / jabatan..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="type" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Kelompok</option>
                    @foreach(['Pimpinan', 'Kasi / Kaur', 'Kepala Dusun', 'Staf'] as $t)
                        <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.pejabat.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Pejabat</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Nama &amp; Jabatan</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pejabats as $pejabat)
                    <tr>
                        <td class="px-4 py-3 font-bold text-gray-500">#{{ $pejabat->sort_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $pejabat->image }}" alt="" class="w-10 h-10 rounded-xl object-cover object-top bg-gray-100 shrink-0" />
                                <div>
                                    <span class="font-bold text-gray-900 block">{{ $pejabat->name }}</span>
                                    <span class="text-[11px] text-gray-500">{{ $pejabat->position }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $pejabat->type }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $pejabat->period ?: '—' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.pejabat.edit', $pejabat) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.pejabat.destroy', $pejabat) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pejabat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada data perangkat desa ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pejabats->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $pejabats->links() }}</div>
    @endif
</div>
@endsection
