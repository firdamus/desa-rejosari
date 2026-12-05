@extends('backend.layouts.app')

@section('title', 'Subscriber Newsletter — Admin')
@section('heading', 'Daftar Subscriber Newsletter')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden max-w-4xl">
    <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Email Terdaftar ({{ $newsletters->total() }})</h2>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('admin.newsletter.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari email..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
                <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl cursor-pointer">Cari</button>
            </form>
            <a href="{{ route('admin.newsletter.export') }}" class="px-4 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl">
                Export CSV
            </a>
        </div>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($newsletters as $n)
            <div class="px-5 py-3.5 flex items-center justify-between text-xs">
                <div>
                    <span class="font-bold text-gray-800">{{ $n->email }}</span>
                    <span class="text-gray-400 ml-2">{{ $n->created_at?->format('d M Y H:i') }} WIB</span>
                </div>
                <form action="{{ route('admin.newsletter.destroy', $n) }}" method="POST" onsubmit="return confirm('Hapus subscriber ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 font-bold hover:underline cursor-pointer">Hapus</button>
                </form>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-gray-400">Belum ada subscriber newsletter.</div>
        @endforelse
    </div>
    @if($newsletters->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $newsletters->links() }}</div>
    @endif
</div>
@endsection
