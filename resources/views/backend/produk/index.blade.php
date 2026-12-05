@extends('backend.layouts.app')

@section('title', 'Kelola Produk Lapak — Admin')
@section('heading', 'Kelola Produk Lapak Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Produk UMKM ({{ $products->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.produk.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk / pelapak..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <select name="category" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="availability" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                    <option value="">Semua Stok</option>
                    <option value="ready" @selected($availability === 'ready')>Ready</option>
                    <option value="empty" @selected($availability === 'empty')>Habis</option>
                </select>
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Filter</button>
            </form>
            <a href="{{ route('admin.produk.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Produk</a>
        </div>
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
                @forelse($products as $prod)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $prod->image }}" alt="" class="w-12 h-9 rounded-lg object-cover bg-gray-100 shrink-0" />
                                <div>
                                    <span class="font-bold text-gray-900 block line-clamp-1">{{ $prod->name }}</span>
                                    <span class="text-[11px] text-gray-400">{{ $prod->category }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $prod->pelapak?->name }}</td>
                        <td class="px-4 py-3 font-bold text-[#1a5c2a]">Rp {{ number_format($prod->price, 0, ',', '.') }} / {{ $prod->unit }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $prod->is_available ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                {{ $prod->is_available ? 'Ready' : 'Habis' }}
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
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Tidak ada produk ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $products->links() }}</div>
    @endif
</div>
@endsection
