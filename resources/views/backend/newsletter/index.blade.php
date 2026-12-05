@extends('backend.layouts.app')

@section('title', 'Subscriber Newsletter — Admin')
@section('heading', 'Daftar Subscriber Newsletter')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden max-w-3xl">
    <div class="p-5 border-b border-gray-100">
        <h2 class="font-bold text-gray-900 text-sm">Email Terdaftar ({{ $newsletters->total() }})</h2>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($newsletters as $n)
            <div class="px-5 py-3.5 flex items-center justify-between text-xs">
                <div>
                    <span class="font-bold text-gray-800">{{ $n->email }}</span>
                    <span class="text-gray-400 ml-2">{{ $n->created_at?->format('d M Y H:i') }}</span>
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
    <div class="p-4 border-t border-gray-100">{{ $newsletters->links() }}</div>
</div>
@endsection
