@extends('backend.layouts.app')

@section('title', 'Pengaturan Desa & Geotagging — Admin')
@section('heading', 'Pengaturan Website Desa & Geotagging')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')

    {{-- 1. IDENTITAS & LOGO --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-6">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">1</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Identitas Wilayah &amp; Logo Resmi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Digunakan di navbar, footer, judul halaman, dan kop layanan surat resmi.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Nama Desa</label>
                <input type="text" name="village_name" required value="{{ old('village_name', $settings['village_name']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kecamatan</label>
                <input type="text" name="district_name" required value="{{ old('district_name', $settings['district_name']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kabupaten</label>
                <input type="text" name="regency_name" required value="{{ old('regency_name', $settings['regency_name']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Provinsi</label>
                <input type="text" name="province_name" required value="{{ old('province_name', $settings['province_name']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kode Pos</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $settings['postal_code']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Kode Wilayah Kemendagri</label>
                <input type="text" name="kemendagri_code" value="{{ old('kemendagri_code', $settings['kemendagri_code']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Slogan / Tagline Desa</label>
                <input type="text" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>

        {{-- Logo Box (Rapi & Sejajar) --}}
        <div class="bg-slate-50 border border-slate-300 rounded-2xl p-4 sm:p-5">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-end">
                <div class="lg:col-span-4 flex items-center gap-3.5 bg-white border border-slate-300 rounded-xl p-3">
                    <img id="logo-preview" src="{{ $settings['logo'] }}" alt="Logo Desa" class="h-14 w-14 object-contain rounded-lg bg-slate-50 p-1.5 border border-slate-300 shrink-0" />
                    <div class="text-xs min-w-0">
                        <span class="font-extrabold text-slate-900 block">Logo Aktif</span>
                        <span class="text-slate-500 block mt-0.5 leading-snug">Dipakai di Navbar, Footer &amp; Admin</span>
                    </div>
                </div>
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Upload Logo Baru</label>
                    <input type="file" name="logo_file" accept="image/*" data-preview-target="logo-preview" class="w-full rounded-xl" />
                </div>
                <div class="lg:col-span-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Atau Path / URL Logo</label>
                    <input type="text" name="logo" value="{{ old('logo', $settings['logo']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Meta Description SEO (Google &amp; WhatsApp Preview)</label>
            <textarea name="meta_description" rows="2" class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('meta_description', $settings['meta_description']) }}</textarea>
        </div>
    </section>

    {{-- 2. GEOTAGGING & BATAS WILAYAH --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-6">
        <div class="border-b border-slate-300 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">2</span>
                <div>
                    <h2 class="font-extrabold text-slate-900 text-base">Geotagging Koordinat Wilayah &amp; Batas Administrasi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Klik pada peta, geser pin marker, atau gunakan tombol GPS Geotagging untuk menetapkan koordinat resmi desa.</p>
                </div>
            </div>
            <button type="button" id="btn-geotag-gps" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#1a5c2a] hover:bg-[#134520] text-white text-xs font-bold rounded-xl shadow-xs cursor-pointer shrink-0">
                <span>Ambil Lokasi GPS (Geotagging)</span>
            </button>
        </div>

        <div id="geotag-status" class="hidden text-xs px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 font-semibold"></div>

        <div class="w-full h-64 sm:h-80 rounded-2xl overflow-hidden border-2 border-slate-300 z-10 relative" id="admin-geotag-map"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Latitude (LS / LU)</label>
                <input type="text" id="input-latitude" name="latitude" required value="{{ old('latitude', $settings['latitude']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Longitude (BT)</label>
                <input type="text" id="input-longitude" name="longitude" required value="{{ old('longitude', $settings['longitude']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm font-mono" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Ketinggian (Mdpl)</label>
                <input type="text" name="elevation" required value="{{ old('elevation', $settings['elevation']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Zoom Peta (5–20)</label>
                <input type="number" id="input-map-zoom" name="map_zoom" min="5" max="20" required value="{{ old('map_zoom', $settings['map_zoom']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Label Titik Geotagging</label>
            <input type="text" name="geotag_label" required value="{{ old('geotag_label', $settings['geotag_label']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>

        <div class="pt-4 border-t border-slate-300 space-y-4">
            <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Batas Wilayah Administrasi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Batas Utara</label>
                    <input type="text" name="border_north" required value="{{ old('border_north', $settings['border_north']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Batas Timur</label>
                    <input type="text" name="border_east" required value="{{ old('border_east', $settings['border_east']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Batas Selatan</label>
                    <input type="text" name="border_south" required value="{{ old('border_south', $settings['border_south']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Batas Barat</label>
                    <input type="text" name="border_west" required value="{{ old('border_west', $settings['border_west']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROFIL, SEJARAH, VISI & MISI --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-5">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">3</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Narasi Beranda, Profil, Sejarah, Visi &amp; Misi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Konten profil resmi desa yang ditampilkan di halaman Beranda dan Tentang Desa.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Badge Hero Beranda</label>
                <input type="text" name="hero_badge" required value="{{ old('hero_badge', $settings['hero_badge']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Judul Utama Hero Beranda</label>
                <input type="text" name="hero_title" required value="{{ old('hero_title', $settings['hero_title']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Subjudul Hero Beranda</label>
            <textarea name="hero_subtitle" rows="2" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Profil Singkat Desa (Beranda)</label>
            <textarea name="about_short" rows="3" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('about_short', $settings['about_short']) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Asal Usul &amp; Sejarah Desa (Pisahkan paragraf dengan baris kosong)</label>
            <textarea name="history_text" rows="5" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('history_text', $settings['history_text']) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Visi Pembangunan Desa</label>
            <textarea name="vision" rows="2" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('vision', $settings['vision']) }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Misi Kerja Desa (Satu poin misi per baris)</label>
            <textarea name="missions" rows="4" required class="w-full px-4 py-3 rounded-xl text-sm leading-relaxed">{{ old('missions', $settings['missions']) }}</textarea>
        </div>
    </section>

    {{-- 4. KONTAK, SATUAN LINGKUNGAN & SOSIAL MEDIA --}}
    <section class="bg-white rounded-2xl border border-slate-300 shadow-xs p-6 sm:p-7 space-y-5">
        <div class="border-b border-slate-300 pb-4 flex items-start gap-3">
            <span class="w-7 h-7 rounded-lg bg-[#1a5c2a] text-white text-xs font-black flex items-center justify-center shrink-0 mt-0.5">4</span>
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Kontak Resmi, RW/RT &amp; Media Sosial</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ditampilkan pada footer, halaman layanan surat, dan profil perangkat desa.</p>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Alamat Lengkap Kantor Desa</label>
            <input type="text" name="address" required value="{{ old('address', $settings['address']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Telepon / WhatsApp Kantor</label>
                <input type="text" name="phone" required value="{{ old('phone', $settings['phone']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Email Resmi</label>
                <input type="email" name="email" required value="{{ old('email', $settings['email']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Jam Layanan Kantor</label>
                <input type="text" name="service_hours" required value="{{ old('service_hours', $settings['service_hours']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Jumlah RW</label>
                <input type="number" name="rw_count" min="0" required value="{{ old('rw_count', $settings['rw_count']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Jumlah RT</label>
                <input type="number" name="rt_count" min="0" required value="{{ old('rt_count', $settings['rt_count']) }}" class="w-full px-4 py-2.5 rounded-xl text-sm" />
            </div>
        </div>

        <div class="pt-4 border-t border-slate-300 space-y-4">
            <h3 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Tautan Media Sosial Resmi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL Facebook (Kosongkan jika tidak ada)</label>
                    <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" placeholder="https://facebook.com/..." class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL Instagram</label>
                    <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://instagram.com/..." class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL YouTube</label>
                    <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}" placeholder="https://youtube.com/..." class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">URL TikTok</label>
                    <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok']) }}" placeholder="https://tiktok.com/..." class="w-full px-4 py-2.5 rounded-xl text-sm" />
                </div>
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-[#1a5c2a] hover:bg-[#134520] text-white font-bold rounded-xl text-sm shadow-md transition-all cursor-pointer">
            Simpan Pengaturan Website &amp; Geotagging
        </button>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const latInput = document.getElementById('input-latitude');
    const lngInput = document.getElementById('input-longitude');
    const zoomInput = document.getElementById('input-map-zoom');
    const statusBox = document.getElementById('geotag-status');
    const gpsBtn = document.getElementById('btn-geotag-gps');

    const initLat = parseFloat(latInput.value) || -4.1639;
    const initLng = parseFloat(lngInput.value) || 104.6821;
    const initZoom = parseInt(zoomInput.value, 10) || 14;

    if (typeof L !== 'undefined') {
        const map = L.map('admin-geotag-map').setView([initLat, initLng], initZoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map)
            .bindPopup('<strong>Titik Geotagging Desa Rejosari</strong><br>Geser pin atau klik peta untuk memperbarui koordinat.')
            .openPopup();

        function syncCoords(lat, lng, msg) {
            latInput.value = Number(lat).toFixed(6);
            lngInput.value = Number(lng).toFixed(6);
            marker.setLatLng([lat, lng]);
            if (msg && statusBox) {
                statusBox.textContent = msg;
                statusBox.classList.remove('hidden');
            }
        }

        marker.on('dragend', () => {
            const pos = marker.getLatLng();
            syncCoords(pos.lat, pos.lng, `Titik geotagging diperbarui: ${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)}`);
        });

        map.on('click', (e) => {
            syncCoords(e.latlng.lat, e.latlng.lng, `Titik geotagging dipilih pada peta: ${e.latlng.lat.toFixed(6)}, ${e.latlng.lng.toFixed(6)}`);
        });

        map.on('zoomend', () => {
            zoomInput.value = map.getZoom();
        });

        [latInput, lngInput].forEach((el) => {
            el.addEventListener('change', () => {
                const la = parseFloat(latInput.value);
                const ln = parseFloat(lngInput.value);
                if (!Number.isNaN(la) && !Number.isNaN(ln)) {
                    marker.setLatLng([la, ln]);
                    map.panTo([la, ln]);
                }
            });
        });

        gpsBtn?.addEventListener('click', () => {
            if (!navigator.geolocation) {
                statusBox.textContent = 'Browser Anda tidak mendukung fitur GPS Geotagging.';
                statusBox.classList.remove('hidden');
                return;
            }
            statusBox.textContent = 'Mengambil koordinat GPS perangkat Anda...';
            statusBox.classList.remove('hidden');
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const { latitude, longitude, accuracy } = pos.coords;
                    syncCoords(latitude, longitude, `Geotagging GPS berhasil (${latitude.toFixed(6)}, ${longitude.toFixed(6)}, akurasi ±${Math.round(accuracy)}m).`);
                    map.setView([latitude, longitude], 16);
                },
                (err) => {
                    statusBox.textContent = `Gagal mengambil lokasi GPS: ${err.message}. Silakan klik langsung pada peta.`;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }
});
</script>
@endsection
