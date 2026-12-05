@extends('frontend.layouts.app')

@section('title', 'Tentang Desa — Portal Desa Rejosari')

@section('content')
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6">
    <div class="space-y-12 pb-16" id="tentang-desa-container">
        {{-- Cover --}}
        <section class="relative h-96 rounded-2xl overflow-hidden shadow-lg" id="about-cover">
            <img src="{{ asset('images/foto-bersama-perangkat-desa.jpg') }}" alt="Perangkat Desa Rejosari" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/40 to-transparent"></div>
            <div class="absolute bottom-0 inset-x-0 p-6 sm:p-10 space-y-3 text-white">
                <span class="px-3 py-1 bg-emerald-600/95 text-white text-[10px] font-bold rounded-lg uppercase tracking-wider">
                    PRESERVASI ALAM &amp; TATA KELOLA DIGITAL
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-none">
                    Mengenal Lebih Dekat Desa Rejosari
                </h1>
                <p class="text-emerald-100 text-sm sm:text-base max-w-2xl leading-relaxed">
                    Memadukan potensi agraris yang produktif, nilai kearifan lokal masyarakat, serta tata kelola pemerintahan berbasis digital untuk mewujudkan pelayanan publik yang transparan dan berkelanjutan.
                </p>
            </div>
        </section>

        {{-- Sub-tab Pills --}}
        <div class="flex flex-wrap gap-2">
            @foreach([
                'profil-sejarah' => 'Profil & Sejarah',
                'pemerintahan' => 'Pemerintahan',
                'kegiatan' => 'Kegiatan',
                'galeri' => 'Galeri',
                'saran' => 'Saran & Pengaduan',
            ] as $key => $label)
                <a href="{{ route('tentang.index', $key) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition-all {{ $sub === $key ? 'bg-[#1a5c2a] text-white border-[#1a5c2a] shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-[#1a5c2a] hover:text-[#1a5c2a]' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- PROFIL & SEJARAH --}}
        @if($sub === 'profil-sejarah')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-10">
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-4">
                        <h3 class="font-extrabold text-emerald-950 text-xl tracking-tight border-b border-gray-100 pb-3">Asal Usul &amp; Sejarah Desa</h3>
                        <div class="space-y-4 text-gray-700 text-sm sm:text-base leading-relaxed">
                            <p>Desa Rejosari resmi berdiri pada tahun 1952 seiring penguatan tata kelola agraria masyarakat pasca kemerdekaan Republik Indonesia. Nama "Rejosari" diwariskan oleh para tokoh perintis dan sesepuh masyarakat tani yang bermakna kemakmuran bersama serta tekad luhur untuk terus bertumbuh dalam semangat persaudaraan.</p>
                            <p>Berawal dari pengelolaan lahan agraris dan pembangunan sistem irigasi tradisional secara bergotong royong, wilayah dusun berkembang secara terstruktur dari generasi ke generasi. Memasuki era transformasi digital, Pemerintah Desa Rejosari terus memperkuat sektor pertanian produktif, pemberdayaan UMKM warga, serta layanan informasi publik menuju <strong>Desa Mandiri dan Berdaya Saing</strong>.</p>
                        </div>
                    </div>

                    <div class="bg-emerald-950 text-white p-6 sm:p-8 rounded-2xl shadow-inner space-y-6">
                        <h3 class="font-extrabold text-white text-xl tracking-tight border-b border-emerald-800 pb-3">Visi, Misi &amp; Rencana Pembangunan</h3>
                        <div class="space-y-4">
                            <div class="space-y-1 bg-emerald-900/45 p-4 rounded-xl border border-emerald-800">
                                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Visi Utama Pembangunan</span>
                                <p class="text-sm font-bold sm:text-base text-white">"Terwujudnya Desa Rejosari yang Mandiri, Sejahtera, Berbudaya Luhur Berbasis Pertanian Cerdas, Serta Unggul dalam Mutu Pelayanan Digital pada Tahun 2030."</p>
                            </div>
                            <div class="space-y-3 pt-2">
                                <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Misi Kerja Unggulan</span>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-emerald-100">
                                    @foreach([
                                        'Meningkatkan efisiensi pelayanan sipil melalui transformasi loket digital mandiri 24 jam.',
                                        'Mengembangkan potensi beras organik dan produk anyaman bernilai jual tinggi guna meluaskan lapangan kerja pemuda.',
                                        'Membangun prasarana perhubungan antar dusun serta menjamin nol kasus kesehatan buruk (Gizi/Stunting).'
                                    ] as $i => $misi)
                                        <li class="flex items-start">
                                            <span class="h-5 w-5 rounded-full bg-emerald-800 text-emerald-300 font-extrabold text-xs flex items-center justify-center mr-2.5 shrink-0">{{ $i + 1 }}</span>
                                            <span>{{ $misi }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-5">
                        <h3 class="font-extrabold text-emerald-950 text-base tracking-tight border-b border-gray-100 pb-3">Informasi Geografis</h3>
                        <div class="space-y-4 text-xs sm:text-sm text-gray-700">
                            <p class="leading-relaxed">Rejosari terletak pada koordinat geografis -6.8452 LS dan 107.5684 BT, berada di dataran sedang berketinggian sekitar 420 Mdpl.</p>
                            <div class="space-y-3.5 border-t border-gray-50 pt-3">
                                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Batas Wilayah Administrasi</span>
                                <div class="space-y-2">
                                    @foreach(['Utara' => 'Desa Wanawarna', 'Timur' => 'Sungai Cihanjung', 'Selatan' => 'Kecamatan Kertarahayu', 'Barat' => 'Desa Sindangjaya'] as $arah => $nama)
                                        <div class="flex justify-between py-1 border-b border-gray-50">
                                            <span class="font-semibold text-gray-500">{{ $arah }}</span>
                                            <span class="font-bold text-gray-950">{{ $nama }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- PEMERINTAHAN / PEJABAT --}}
        @if($sub === 'pemerintahan')
            <div class="space-y-10" id="pejabat-desa-segment">
                <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
                    <div>
                        <h3 class="font-extrabold text-emerald-950 text-xl tracking-tight text-center">Bagan Struktur Organisasi Pemerintah Desa</h3>
                        <p class="text-center text-xs text-gray-400 mt-0.5">Hierarki kepemimpinan dan pembagian pos koordinasi tugas</p>
                    </div>
                    <div class="flex flex-col items-center space-y-0 pt-4 w-full">
                        <div class="bg-[#1a5c2a] text-white rounded-xl shadow-md px-6 py-3 text-center border border-emerald-500 min-w-[220px]">
                            <span class="text-[9px] font-extrabold text-emerald-200 uppercase tracking-wider block">Kepala Desa</span>
                            <span class="block font-bold text-sm mt-0.5">Sriono</span>
                        </div>
                        <div class="h-6 w-0.5 bg-gray-300"></div>
                        <div class="bg-emerald-700 text-white rounded-xl shadow-md px-6 py-3 text-center border border-emerald-600 min-w-[220px]">
                            <span class="text-[9px] font-extrabold text-emerald-200 uppercase tracking-wider block">Sekretaris Desa</span>
                            <span class="block font-bold text-sm mt-0.5">Sudarno</span>
                        </div>
                        <div class="h-6 w-0.5 bg-gray-300"></div>
                        <div class="relative flex justify-center w-full max-w-md">
                            <div class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-gray-300"></div>
                            <div class="grid grid-cols-2 gap-4 w-full pt-6">
                                @foreach([['Bendahara', 'Agus Trihartanto'], ['Kaur Pembangunan', 'Santoso']] as [$lbl, $nm])
                                    <div class="flex flex-col items-center">
                                        <div class="h-6 w-0.5 bg-gray-300"></div>
                                        <div class="border bg-indigo-50 border-indigo-200 text-indigo-900 text-xs rounded-xl px-3 py-2.5 text-center shadow-sm w-full">
                                            <span class="text-[9px] font-extrabold block mb-0.5 uppercase tracking-wider opacity-70">{{ $lbl }}</span>
                                            <span class="font-bold text-xs block">{{ $nm }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="h-6 w-0.5 bg-gray-300 mt-2"></div>
                        <div class="w-full max-w-5xl">
                            <p class="text-center text-[9px] font-extrabold text-amber-700 uppercase tracking-wider mb-3 bg-amber-50 border border-amber-200 rounded-lg py-1.5">Kepala Dusun (Kadus)</p>
                            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                                @foreach([
                                    ['Lukman', 'Kadus 1'], ['Sukijan', 'Kadus 2'], ['Suyono', 'Kadus 3'],
                                    ['Warjimanto', 'Kadus 4'], ['Sumardi', 'Kadus 5'], ['M. Soim', 'Kadus 6']
                                ] as [$nm, $kd])
                                    <div class="bg-amber-50 border border-amber-200 rounded-xl px-2 py-2.5 text-center shadow-sm">
                                        <span class="font-bold text-[10px] text-amber-900 block">{{ $nm }}</span>
                                        <span class="text-[9px] text-amber-700 block mt-0.5">{{ $kd }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6" id="pejabat-aktif-list">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Daftar Pejabat Desa Aktif</h4>
                        <span class="text-xs text-gray-400">Klik foto untuk detail profil lengkap</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
                        @foreach($pejabats as $pejabat)
                            @php
                                $badgeColor = match($pejabat->type) {
                                    'Pimpinan' => 'bg-[#1a5c2a]',
                                    'Kasi / Kaur' => 'bg-indigo-600',
                                    'Kepala Dusun' => 'bg-amber-500',
                                    default => 'bg-gray-500',
                                };
                            @endphp
                            <a href="{{ route('pejabat.show', $pejabat->slug) }}"
                               class="group bg-white rounded-xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-lg hover:-translate-y-1 block">
                                <div class="h-52 bg-gray-100 relative overflow-hidden">
                                    <img src="{{ $pejabat->image }}" alt="{{ $pejabat->name }}" class="w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-110" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    <div class="absolute top-2 left-2">
                                        <span class="px-2 py-0.5 font-extrabold text-[9px] uppercase tracking-wider rounded-md text-white {{ $badgeColor }}">{{ $pejabat->type }}</span>
                                    </div>
                                    <div class="absolute bottom-0 left-0 right-0 p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="text-[10px] text-white font-semibold bg-[#1a5c2a]/80 px-2 py-1 rounded-md">Lihat Profil &rarr;</span>
                                    </div>
                                </div>
                                <div class="p-3.5 space-y-0.5">
                                    <h5 class="font-extrabold text-gray-950 text-xs group-hover:text-[#1a5c2a] transition-colors line-clamp-1">{{ $pejabat->name }}</h5>
                                    <p class="text-[10px] font-semibold text-gray-400 line-clamp-2 leading-snug">{{ $pejabat->position }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- KEGIATAN --}}
        @if($sub === 'kegiatan')
            <div class="space-y-6" id="kegiatan-desa-segment">
                <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Jadwal &amp; Agenda Desa Terjadwal</h4>
                <div class="space-y-4">
                    @foreach($kegiatans as $keg)
                        @php
                            $statusClass = match($keg->status) {
                                'Akan Datang' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                'Sedang Berlangsung' => 'bg-orange-50 text-orange-700 border border-orange-100',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 sm:p-6 lg:grid lg:grid-cols-12 lg:gap-6 items-start">
                            <div class="lg:col-span-3 space-y-2.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $statusClass }}">{{ $keg->status }}</span>
                                <div class="space-y-0.5">
                                    <span class="block font-extrabold text-emerald-950 text-base">{{ $keg->date }}</span>
                                    <span class="block text-xs text-gray-400 font-medium">{{ $keg->time }}</span>
                                </div>
                            </div>
                            <div class="lg:col-span-9 mt-4 lg:mt-0 space-y-3">
                                <h5 class="font-extrabold text-gray-950 text-base leading-tight">{{ $keg->title }}</h5>
                                <p class="text-gray-600 text-xs sm:text-sm leading-relaxed">{{ $keg->description }}</p>
                                <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-gray-400 pt-1 font-medium">
                                    <span><strong>Tempat:</strong> {{ $keg->location }}</span>
                                    <span><strong>Penyelenggara:</strong> {{ $keg->organizer }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- GALERI --}}
        @if($sub === 'galeri')
            <div class="space-y-6" id="galeri-desa-segment">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <h4 class="font-bold text-gray-900 text-lg border-l-4 border-[#1a5c2a] pl-3">Galeri &amp; Dokumentasi Kegiatan</h4>
                    <div class="flex flex-wrap gap-1 bg-gray-50 border border-gray-100 p-1 rounded-xl">
                        @foreach(['All', 'Fasilitas', 'Pariwisata', 'Kegiatan', 'UMKM', 'Budaya', 'Kesehatan'] as $filt)
                            <a href="{{ route('tentang.index', ['sub' => 'galeri', 'kategori' => $filt]) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $galleryFilter === $filt ? 'bg-[#1a5c2a] text-white shadow-sm' : 'text-gray-500 hover:text-[#1a5c2a] hover:bg-white/60' }}">
                                {{ $filt === 'All' ? 'Semua' : $filt }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if($galeris->isEmpty())
                    <div class="text-center py-12 bg-white border border-dashed border-gray-200 rounded-xl text-gray-500 text-sm">
                        Belum ada foto pada kategori ini.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($galeris as $item)
                            <a href="{{ route('galeri.show', $item->slug) }}"
                               class="group relative bg-white border border-gray-100 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md block">
                                <div class="h-60 overflow-hidden relative bg-gray-100">
                                    <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                        <div>
                                            <span class="text-[10px] uppercase font-bold text-emerald-300">{{ $item->category }}</span>
                                            <h5 class="font-extrabold text-white text-sm line-clamp-1">{{ $item->title }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-4 space-y-1.5 bg-gray-50/50">
                                    <div class="flex justify-between items-center">
                                        <span class="font-extrabold text-xs text-gray-800 line-clamp-1">{{ $item->title }}</span>
                                        <span class="text-[10px] text-gray-400 font-bold shrink-0 ml-2">{{ $item->date }}</span>
                                    </div>
                                    @if($item->description)
                                        <p class="text-[11px] text-gray-500 line-clamp-2 leading-relaxed">{{ $item->description }}</p>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- SARAN & PENGADUAN --}}
        @if($sub === 'saran')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" id="saran-masukan-segment">
                <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
                    <div class="space-y-1">
                        <h4 class="font-extrabold text-emerald-950 text-lg tracking-tight">Kanal Aspirasi &amp; Pengaduan Warga</h4>
                        <p class="text-xs text-gray-500">Sampaikan kritik, saran pengabdian, maupun aduan demi kebaikan Rejosari.</p>
                    </div>

                    @if(session('saran_success'))
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 p-4 rounded-xl text-xs leading-relaxed font-semibold">
                            {{ session('saran_success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl text-xs space-y-1">
                            @foreach($errors->all() as $err)
                                <div>&bull; {{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('saran.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-name">Nama (Opsional)</label>
                            <input id="feedback-name" name="name" type="text" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                                   class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all" />
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-email">Alamat Email</label>
                            <input id="feedback-email" name="email" type="email" required value="{{ old('email') }}" placeholder="Contoh: herry.k@mail.com"
                                   class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all" />
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-category">Klasifikasi</label>
                            <select id="feedback-category" name="category"
                                    class="w-full px-4 py-3 bg-white border border-emerald-100 rounded-xl text-gray-700 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="Saran" @selected(old('category') === 'Saran')>Saran Umum Pembangunan</option>
                                <option value="Aspirasi" @selected(old('category') === 'Aspirasi')>Aspirasi Warga / Opini</option>
                                <option value="Kritik" @selected(old('category') === 'Kritik')>Kritik Tata Kelola Pelayanan</option>
                                <option value="Aduan" @selected(old('category') === 'Aduan')>Aduan Masalah / Kerusakan Infrastruktur</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase" for="feedback-message">Isi Pesan</label>
                            <textarea id="feedback-message" name="message" rows="4" required placeholder="Tuliskan keluhan atau ide pembangunan Anda..."
                                      class="w-full px-4 py-3 bg-gray-50 border border-emerald-100 rounded-xl text-gray-800 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">{{ old('message') }}</textarea>
                        </div>
                        <button type="submit"
                                class="w-full flex items-center justify-center space-x-2 px-5 py-3.5 bg-[#1a5c2a] hover:bg-[#134520] text-white font-semibold rounded-xl text-xs sm:text-sm shadow-md transition-all cursor-pointer">
                            <span>Kirim Saran Pengaduan</span>
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-6 space-y-5">
                    <h4 class="font-bold text-emerald-950 text-base">Daftar Aspirasi Warga Terkini</h4>
                    <div class="space-y-4 max-h-[540px] overflow-y-auto pr-1">
                        @foreach($sarans as $feedback)
                            @php
                                $catClass = match($feedback->category) {
                                    'Aduan' => 'bg-red-50 text-red-700 border border-red-100',
                                    'Kritik' => 'bg-orange-50 text-orange-700 border border-orange-100',
                                    default => 'bg-emerald-50 text-emerald-800',
                                };
                            @endphp
                            <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-2.5">
                                <div class="flex justify-between items-center">
                                    <span class="px-2 py-0.5 text-[9px] font-bold rounded-md {{ $catClass }}">{{ $feedback->category }}</span>
                                    <span class="text-[10px] text-gray-400 font-medium">Diterima: {{ $feedback->submitted_date ?? $feedback->created_at?->format('d M Y') }}</span>
                                </div>
                                <p class="text-gray-600 text-xs sm:text-sm bg-gray-50 p-3 rounded-lg leading-relaxed italic border-l-2 border-emerald-500">
                                    "{{ $feedback->message }}"
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
