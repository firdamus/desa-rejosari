@extends('backend.layouts.app')

@section('title', 'Kelola Pelapak UMKM — Admin')
@section('heading', 'Kelola Pelapak UMKM')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Pelapak UMKM ({{ $pelapaks->total() }})</h2>
        <a href="{{ route('admin.pelapak.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Pelapak</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Pelapak</th>
                    <th class="px-4 py-3">No. WhatsApp</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($pelapaks as $pel)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            <div class="flex items-center gap-3">
                                <img src="{{ $pel->avatar }}" alt="" class="w-9 h-9 rounded-lg object-cover shrink-0 bg-gray-100" />
                                <span>{{ $pel->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $pel->phone }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $pel->address }}</td>
                        <td class="px-4 py-3 font-bold">{{ $pel->products_count }}</td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.pelapak.edit', $pel) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.pelapak.destroy', $pel) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelapak ini beserta semua produknya?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $pelapaks->links() }}</div>
</div>
@endsection
