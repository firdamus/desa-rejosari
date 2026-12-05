@extends('backend.layouts.app')

@section('title', 'Kelola Produk Lapak — Admin')
@section('heading', 'Kelola Produk Lapak Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Produk UMKM ({{ $products->total() }})</h2>
        <a href="{{ route('admin.produk.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Produk</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Produk</th>
                    <th class="px-4 py-3">Pelapak</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $prod)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            <div class="flex items-center gap-3">
                                <img src="{{ $prod->image }}" alt="" class="w-10 h-10 rounded-lg object-cover shrink-0 bg-gray-100" />
                                <div>
                                    <span class="block line-clamp-1">{{ $prod->name }}</span>
                                    <span class="text-[10px] text-gray-400">{{ $prod->category }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $prod->pelapak?->name }}</td>
                        <td class="px-4 py-3 font-bold text-[#1a5c2a]">Rp {{ number_format($prod->price, 0, ',', '.') }} / {{ $prod->unit }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold text-white {{ $prod->is_available ? 'bg-emerald-600' : 'bg-red-600' }}">
                                {{ $prod->is_available ? 'READY' : 'HABIS' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.produk.edit', $prod) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.produk.destroy', $prod) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-100">{{ $products->links() }}</div>
</div>
@endsection
