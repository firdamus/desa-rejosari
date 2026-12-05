@extends('backend.layouts.app')

@section('title', 'Kelola APBDes — Admin')
@section('heading', 'Transparansi APBDes / Dana Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Pos APBDes ({{ $items->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.apbdes.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari uraian..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="tahun" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Tahun</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" @selected($tahun == $y)>{{ $y }}</option>
                    @endforeach
                </select>
                <select name="kategori" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach(['Pendapatan', 'Belanja', 'Pembiayaan'] as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.apbdes.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
                + Tambah Pos APBDes
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Uraian Anggaran</th>
                    <th class="px-4 py-3 text-right">Anggaran</th>
                    <th class="px-4 py-3 text-right">Realisasi</th>
                    <th class="px-4 py-3 text-center">Capai</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($items as $item)
                    <tr>
                        <td class="px-4 py-3 font-bold text-gray-800">{{ $item->tahun }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $item->kategori === 'Pendapatan' ? 'bg-emerald-50 text-emerald-700' : ($item->kategori === 'Belanja' ? 'bg-amber-50 text-amber-800' : 'bg-indigo-50 text-indigo-700') }}">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-gray-900 block">{{ $item->uraian }}</span>
                            @if($item->keterangan)<span class="text-[11px] text-gray-400">{{ $item->keterangan }}</span>@endif
                        </td>
                        <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-mono font-bold text-emerald-800">Rp {{ number_format($item->realisasi, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center font-bold">{{ $item->persentase }}%</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.apbdes.edit', $item) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.apbdes.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pos anggaran ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">Belum ada data APBDes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $items->links() }}</div>
    @endif
</div>
@endsection
