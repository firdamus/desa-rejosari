@extends('backend.layouts.app')

@section('title', 'Kelola Saran & Aduan — Admin')
@section('heading', 'Aspirasi, Saran & Pengaduan Warga')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Masukan Warga ({{ $sarans->total() }})</h2>
        <form method="GET" action="{{ route('admin.saran.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, email, pesan..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
            <select name="category" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                <option value="">Semua Kategori</option>
                @foreach(['Saran', 'Aspirasi', 'Kritik', 'Aduan'] as $cat)
                    <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                <option value="">Semua Status</option>
                @foreach(['Diterima', 'Diproses', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-2 bg-[#1a5c2a] text-white text-xs font-bold rounded-xl cursor-pointer">Filter</button>
        </form>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($sarans as $s)
            <div class="p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2 py-0.5 rounded font-bold bg-emerald-50 text-[#1a5c2a]">{{ $s->category }}</span>
                            <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $s->status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : ($s->status === 'Diproses' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">{{ $s->status }}</span>
                            <span class="font-bold text-gray-800">{{ $s->name }}</span>
                            <span class="text-gray-400">({{ $s->email }})</span>
                            <span class="text-gray-400">&bull; {{ $s->submitted_date ?? $s->created_at?->format('d M Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-xl border-l-2 border-[#1a5c2a]">"{{ $s->message }}"</p>
                    </div>
                    <form action="{{ route('admin.saran.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus saran ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold cursor-pointer">Hapus</button>
                    </form>
                </div>

                <form action="{{ route('admin.saran.status', $s) }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 bg-slate-50 p-3.5 rounded-xl border border-gray-100">
                    @csrf @method('PATCH')
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" class="w-full px-2.5 py-2 border border-gray-200 rounded-lg text-xs bg-white font-semibold">
                            @foreach(['Diterima', 'Diproses', 'Selesai'] as $st)
                                <option value="{{ $st }}" @selected($s->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-8">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tanggapan Resmi Pemerintah Desa (Tampil ke Publik)</label>
                        <input type="text" name="response" value="{{ $s->response }}" placeholder="Tulis balasan atau tindak lanjut Pemdes..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs bg-white" />
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="w-full px-3 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-lg cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-gray-400">Belum ada saran atau pengaduan warga.</div>
        @endforelse
    </div>
    @if($sarans->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $sarans->links() }}</div>
    @endif
</div>
@endsection
