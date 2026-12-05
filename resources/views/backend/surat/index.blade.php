@extends('backend.layouts.app')

@section('title', 'Kelola Layanan Surat Online — Admin')
@section('heading', 'Permohonan Layanan Surat Warga')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <h2 class="font-bold text-gray-900 text-sm">Daftar Permohonan Surat ({{ $surats->total() }})</h2>
        <form method="GET" action="{{ route('admin.surat.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, nama, NIK..." class="px-3 py-2 border border-gray-200 rounded-xl text-xs" />
            <select name="status" class="px-3 py-2 border border-gray-200 rounded-xl text-xs bg-white">
                <option value="">Semua Status</option>
                @foreach(['Diajukan', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                    <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-2 bg-[#1a5c2a] text-white text-xs font-bold rounded-xl cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="divide-y divide-gray-100">
        @forelse($surats as $s)
            <div class="p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                    <div class="space-y-1.5 text-xs">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono font-black px-2 py-0.5 rounded bg-emerald-50 text-[#1a5c2a]">{{ $s->tracking_code }}</span>
                            <span class="font-bold text-gray-900">{{ $s->jenis_surat }}</span>
                            <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ match($s->status) {
                                'Selesai' => 'bg-emerald-100 text-emerald-800',
                                'Diproses' => 'bg-blue-100 text-blue-800',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-amber-100 text-amber-800',
                            } }}">{{ $s->status }}</span>
                            <span class="text-gray-400">&bull; {{ $s->created_at?->format('d M Y H:i') }} WIB</span>
                        </div>
                        <p class="text-gray-700"><strong>Pemohon:</strong> {{ $s->nama_pemohon }} (NIK: <span class="font-mono">{{ $s->nik }}</span>) &bull; HP: {{ $s->no_hp }}</p>
                        <p class="text-gray-600"><strong>Alamat:</strong> {{ $s->dusun }} &mdash; {{ $s->alamat }}</p>
                        <p class="text-gray-700 bg-gray-50 p-2.5 rounded-lg border-l-2 border-[#1a5c2a]"><strong>Keperluan:</strong> {{ $s->keperluan }} @if($s->keterangan)<br><span class="text-gray-500">Catatan warga: {{ $s->keterangan }}</span>@endif</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.surat.print', $s) }}" target="_blank" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-bold">
                            Cetak Surat
                        </a>
                        <form action="{{ route('admin.surat.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus permohonan surat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-bold cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>

                <form action="{{ route('admin.surat.update', $s) }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 bg-slate-50 p-3.5 rounded-xl border border-gray-100">
                    @csrf @method('PATCH')
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" class="w-full px-2.5 py-2 border border-gray-200 rounded-lg text-xs bg-white font-semibold">
                            @foreach(['Diajukan', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                                <option value="{{ $st }}" @selected($s->status === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nomor Surat Resmi</label>
                        <input type="text" name="nomor_surat" value="{{ $s->nomor_surat }}" placeholder="470/001/PEM-RJS/2026" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs bg-white" />
                    </div>
                    <div class="md:col-span-5">
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Catatan Petugas (Tampil saat Cek Status)</label>
                        <input type="text" name="catatan_admin" value="{{ $s->catatan_admin }}" placeholder="Surat siap diambil di Kantor Desa..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs bg-white" />
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="w-full px-3 py-2 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-lg cursor-pointer">Simpan</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="p-10 text-center text-xs text-gray-400">Belum ada permohonan layanan surat online.</div>
        @endforelse
    </div>

    @if($surats->hasPages())
        <div class="p-4 border-t border-gray-100">{{ $surats->links() }}</div>
    @endif
</div>
@endsection
