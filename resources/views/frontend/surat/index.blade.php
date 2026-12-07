@extends('frontend.layouts.app')

@section('title', 'Layanan Surat Online — ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))
@section('meta_description', 'Ajukan Surat Pengantar, Surat Keterangan Domisili, SKTM, dan Surat Keterangan Usaha secara online serta pantau status permohonan Anda di ' . ($siteSettings['village_name'] ?? 'Desa Rejosari'))

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 pb-16 space-y-8">
    {{-- Header --}}
    <div class="bg-gradient-to-r from-[#123d1d] via-[#1a5c2a] to-emerald-800 rounded-3xl p-6 sm:p-10 text-white shadow-md flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="px-3 py-1 bg-amber-400 text-gray-950 text-[10px] font-black uppercase tracking-wider rounded-lg inline-block">Loket Digital Warga</span>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight">Layanan Permohonan Surat Online</h1>
            <p class="text-emerald-100 text-xs sm:text-sm leading-relaxed">
                Ajukan surat pengantar dan surat keterangan resmi {{ $siteSettings['village_name'] }} secara daring. Setelah selesai diproses dan ditandatangani, surat dapat diambil di Kantor Desa pada jam layanan ({{ $siteSettings['service_hours'] }}).
            </p>
        </div>

        {{-- Lacak Status Surat --}}
        <form method="GET" action="{{ route('surat.index') }}" class="bg-white/10 backdrop-blur-xs border border-white/20 rounded-2xl p-4 sm:p-5 w-full lg:w-96 space-y-2.5">
            <label for="track-kode" class="block text-xs font-bold uppercase tracking-wider text-amber-300">Cek Status Permohonan Surat</label>
            <div class="flex flex-col sm:flex-row gap-2">
                <input id="track-kode" type="text" name="kode" value="{{ $kode }}" placeholder="Masukkan kode (mis. SRT-2026-0001)"
                       class="flex-1 px-3.5 py-2.5 rounded-xl bg-white text-gray-900 text-xs font-mono focus:outline-none focus:ring-2 focus:ring-amber-400" />
                <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-amber-400 hover:bg-amber-500 text-gray-950 font-black rounded-xl text-xs cursor-pointer">
                    Lacak
                </button>
            </div>
        </form>
    </div>

    {{-- Hasil Pelacakan --}}
    @if($trackedSurat)
        <div class="bg-white border-2 border-emerald-200 rounded-2xl p-6 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                <div>
                    <span class="text-[10px] font-bold uppercase text-gray-400 block">Kode Pelacakan</span>
                    <span class="font-mono text-lg font-black text-[#1a5c2a]">{{ $trackedSurat->tracking_code }}</span>
                </div>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-black {{ match($trackedSurat->status) {
                    'Selesai' => 'bg-emerald-600 text-white',
                    'Diproses' => 'bg-blue-600 text-white',
                    'Ditolak' => 'bg-red-600 text-white',
                    default => 'bg-amber-400 text-gray-950',
                } }}">{{ $trackedSurat->status }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div><span class="text-gray-400 block">Jenis Surat</span><strong class="text-gray-900">{{ $trackedSurat->jenis_surat }}</strong></div>
                <div><span class="text-gray-400 block">Pemohon</span><strong class="text-gray-900">{{ $trackedSurat->nama_pemohon }} ({{ $trackedSurat->dusun }})</strong></div>
                <div><span class="text-gray-400 block">Nomor Surat</span><strong class="text-gray-900 font-mono">{{ $trackedSurat->nomor_surat ?: 'Menunggu penomoran' }}</strong></div>
            </div>
            @if($trackedSurat->catatan_admin)
                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3.5 text-xs text-emerald-950">
                    <strong>Catatan Petugas Desa:</strong> {{ $trackedSurat->catatan_admin }}
                </div>
            @endif
        </div>
    @elseif($trackNotFound)
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 text-xs font-semibold">
            Kode pelacakan <span class="font-mono">{{ $kode }}</span> tidak ditemukan. Periksa kembali kode Anda.
        </div>
    @endif

    @if(session('surat_success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 p-4 rounded-2xl text-sm font-bold">
            {{ session('surat_success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-2xl text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>&bull; {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Form Pengajuan --}}
        <form action="{{ route('surat.store') }}" method="POST" class="lg:col-span-8 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
            @csrf
            <div class="border-b border-gray-100 pb-3">
                <h2 class="text-lg font-extrabold text-gray-900">Formulir Pengajuan Surat</h2>
                <p class="text-xs text-gray-500">Isi data sesuai KTP/KK dengan lengkap dan benar.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Jenis Surat</label>
                    <select name="jenis_surat" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($jenisList as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_surat', $selectedJenis) === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Wilayah Dusun</label>
                    <select name="dusun" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach($dusunList as $dsn)
                            <option value="{{ $dsn }}" @selected(old('dusun') === $dsn)>{{ $dsn }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap Pemohon</label>
                    <input type="text" name="nama_pemohon" required value="{{ old('nama_pemohon') }}" placeholder="Sesuai KTP" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">NIK (16 Digit)</label>
                    <input type="text" name="nik" required pattern="[0-9]{16}" maxlength="16" value="{{ old('nik') }}" placeholder="160817xxxxxxxxxx" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm font-mono" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" required value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Alamat Lengkap (RT/RW)</label>
                    <input type="text" name="alamat" required value="{{ old('alamat') }}" placeholder="RT 02 / RW 01, Desa Rejosari" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keperluan Surat</label>
                <textarea name="keperluan" rows="3" required placeholder="Jelaskan tujuan pembuatan surat (mis. persyaratan melamar kerja, pengajuan beasiswa, pembukaan rekening, dll.)" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm">{{ old('keperluan') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Keterangan Tambahan (Opsional)</label>
                <textarea name="keterangan" rows="2" placeholder="Informasi tambahan bila diperlukan..." class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="w-full py-3.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-md transition-all cursor-pointer">
                Kirim Permohonan Surat &rarr;
            </button>
        </form>

        {{-- Panduan --}}
        <aside class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                <h3 class="font-extrabold text-gray-900 text-sm border-l-4 border-[#1a5c2a] pl-3">Alur Pengajuan Surat</h3>
                <ol class="space-y-3 text-xs text-gray-600">
                    <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-emerald-100 text-[#1a5c2a] font-black flex items-center justify-center shrink-0">1</span><span>Isi formulir permohonan secara lengkap dan klik kirim.</span></li>
                    <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-emerald-100 text-[#1a5c2a] font-black flex items-center justify-center shrink-0">2</span><span>Simpan <strong>Kode Pelacakan</strong> (mis. <span class="font-mono">SRT-2026-XXXX</span>) untuk memantau status proses.</span></li>
                    <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-emerald-100 text-[#1a5c2a] font-black flex items-center justify-center shrink-0">3</span><span>Petugas Sekretariat {{ $siteSettings['village_name'] }} memverifikasi dan menerbitkan nomor surat.</span></li>
                    <li class="flex gap-2.5"><span class="w-5 h-5 rounded-full bg-emerald-100 text-[#1a5c2a] font-black flex items-center justify-center shrink-0">4</span><span>Ambil dokumen fisik di Kantor Desa dengan membawa KTP/KK asli untuk verifikasi.</span></li>
                </ol>
            </div>
            <div class="bg-emerald-950 text-white rounded-2xl p-6 space-y-2 text-xs">
                <h3 class="font-bold text-sm text-amber-300">Lokasi Pengambilan Surat</h3>
                <p class="text-emerald-100 leading-relaxed">{{ $siteSettings['address'] }}</p>
                <p class="text-emerald-200 font-semibold pt-1">Jam Layanan: {{ $siteSettings['service_hours'] }}</p>
            </div>
        </aside>
    </div>
</div>
@endsection
