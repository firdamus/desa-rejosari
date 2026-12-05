@extends('backend.layouts.app')

@section('title', 'Kelola Saran & Aduan — Admin')
@section('heading', 'Aspirasi, Saran & Pengaduan Warga')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Masukan Warga ({{ $sarans->total() }})</h2>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($sarans as $s)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1.5 flex-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2 py-0.5 rounded font-bold bg-emerald-50 text-[#1a5c2a]">{{ $s->category }}</span>
                        <span class="font-bold text-gray-800">{{ $s->name }}</span>
                        <span class="text-gray-400">({{ $s->email }})</span>
                        <span class="text-gray-400">&bull; {{ $s->submitted_date ?? $s->created_at?->format('d M Y') }}</span>
                    </div>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-xl border-l-2 border-[#1a5c2a]">"{{ $s->message }}"</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.saran.status', $s) }}" method="POST" class="flex items-center gap-1.5">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs bg-white font-semibold">
                            @foreach(['Diterima', 'Diproses', 'Selesai'] as $st)
                                <option value="{{ $st }}" @selected($s->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </form>
                    <form action="{{ route('admin.saran.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus saran ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold cursor-pointer">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-gray-400">Belum ada saran atau pengaduan warga.</div>
        @endforelse
    </div>
    <div class="p-4 border-t border-gray-100">{{ $sarans->links() }}</div>
</div>
@endsection
