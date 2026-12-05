@extends('backend.layouts.app')

@section('title', 'Kelola Galeri — Admin')
@section('heading', 'Kelola Galeri Foto Desa')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Foto Galeri ({{ $galeris->total() }})</h2>
        <a href="{{ route('admin.galeri.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">+ Tambah Foto</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-5">
        @foreach($galeris as $g)
            <div class="border border-gray-100 rounded-xl overflow-hidden bg-gray-50 flex flex-col">
                <img src="{{ $g->image }}" alt="{{ $g->title }}" class="h-36 w-full object-cover" />
                <div class="p-3 space-y-1 flex-1 flex flex-col">
                    <span class="text-[10px] font-bold text-[#1a5c2a]">{{ $g->category }} &bull; {{ $g->date }}</span>
                    <p class="text-xs font-bold text-gray-800 line-clamp-1">{{ $g->title }}</p>
                    <div class="pt-2 mt-auto flex justify-between text-xs">
                        <a href="{{ route('admin.galeri.edit', $g) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="p-4 border-t border-gray-100">{{ $galeris->links() }}</div>
</div>
@endsection
