@extends('backend.layouts.app')

@section('title', 'Kelola Hero Slider — Admin')
@section('heading', 'Kelola Hero Slider Beranda')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Slide Beranda ({{ $slides->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.hero-slides.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari slide..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Cari</button>
            </form>
            <a href="{{ route('admin.hero-slides.create') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
                + Tambah Slide
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3">Slide</th>
                    <th class="px-4 py-3">Tag</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($slides as $slide)
                    <tr>
                        <td class="px-4 py-3 font-bold text-gray-600">#{{ $slide->sort_order }}</td>
                        <td class="px-4 py-3 max-w-md">
                            <div class="flex items-center gap-3">
                                <img src="{{ $slide->image }}" alt="" class="w-16 h-11 rounded-lg object-cover bg-gray-100 shrink-0" />
                                <div>
                                    <span class="font-bold text-gray-900 block">{{ $slide->title }}</span>
                                    <span class="text-[11px] text-gray-500 line-clamp-1">{{ $slide->subtitle }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold text-[10px]">{{ $slide->tag }}</span></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $slide->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="text-emerald-700 font-bold hover:underline">Edit</a>
                            <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="inline" onsubmit="return confirm('Hapus slide ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">Belum ada data slide hero beranda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($slides->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $slides->links() }}</div>
    @endif
</div>
@endsection
