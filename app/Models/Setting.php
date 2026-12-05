<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Default village settings for Desa Rejosari, Kec. Belitang Jaya, Kab. OKU Timur, Sumatera Selatan.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'village_name' => 'Desa Rejosari',
            'district_name' => 'Kec. Belitang Jaya',
            'regency_name' => 'Kabupaten Ogan Komering Ulu (OKU) Timur',
            'province_name' => 'Sumatera Selatan',
            'postal_code' => '32382',
            'kemendagri_code' => '16.08.17.2001',
            'tagline' => 'Bersatu Untuk Satu Tujuan',
            'logo' => '/images/logo.png',
            'hero_badge' => 'Pemerintah Desa Rejosari • Kec. Belitang Jaya',
            'hero_title' => 'Portal Informasi & Layanan',
            'hero_subtitle' => 'Mewujudkan tata kelola pemerintahan desa yang transparan, akuntabel, dan responsif berbasis pelayanan digital guna mendorong kemandirian ekonomi, pelestarian budaya, serta kesejahteraan masyarakat Desa Rejosari secara berkelanjutan.',
            'about_short' => 'Desa Rejosari merupakan wilayah administratif di Kecamatan Belitang Jaya, Kabupaten Ogan Komering Ulu (OKU) Timur, Provinsi Sumatera Selatan. Didukung potensi agraris yang produktif, pembangunan infrastruktur berkelanjutan, serta semangat gotong royong masyarakat, Pemerintah Desa Rejosari berkomitmen menghadirkan layanan publik yang cepat, terbuka, dan berorientasi pada kesejahteraan warga.',
            'history_text' => "Desa Rejosari resmi berdiri dan berkembang seiring pembukaan kawasan agraris di wilayah Belitang, Kabupaten Ogan Komering Ulu (OKU) Timur, Provinsi Sumatera Selatan. Nama \"Rejosari\" diwariskan oleh para tokoh perintis dan sesepuh masyarakat tani yang bermakna kemakmuran bersama serta tekad luhur untuk terus bertumbuh dalam semangat persaudaraan \"Bersatu Untuk Satu Tujuan\".\n\nBerawal dari pengelolaan lahan persawahan dan perkebunan serta pembangunan sistem irigasi secara bergotong royong, enam wilayah dusun di Desa Rejosari berkembang secara terstruktur dari generasi ke generasi. Memasuki era transformasi digital, Pemerintah Desa Rejosari terus memperkuat sektor pertanian produktif, pemberdayaan UMKM warga, transparansi anggaran, serta layanan informasi publik menuju Desa Mandiri dan Berdaya Saing.",
            'vision' => 'Terwujudnya Desa Rejosari yang Mandiri, Sejahtera, Berbudaya Luhur Berbasis Pertanian Produktif, Serta Unggul dalam Mutu Pelayanan Digital.',
            'missions' => "Meningkatkan kualitas dan efisiensi pelayanan administrasi warga melalui loket layanan desa berbasis digital.\nMengembangkan potensi pertanian, perkebunan, peternakan, dan UMKM lokal bernilai jual tinggi guna memperluas lapangan kerja warga.\nMembangun serta memelihara infrastruktur jalan, irigasi, dan sarana umum antar enam dusun secara merata dan transparan.\nMeningkatkan derajat kesehatan masyarakat, pendidikan, dan pemberdayaan pemuda serta kader posyandu.",
            'address' => 'Jl. Raya Desa Rejosari, Kec. Belitang Jaya, Kab. OKU Timur, Sumatera Selatan 32382',
            'phone' => '+62 811-2345-001',
            'email' => 'pemdes@rejosari.desa.id',
            'service_hours' => 'Senin - Jumat | 08:00 - 15:00 WIB',
            'rw_count' => '12',
            'rt_count' => '42',
            // Geotagging coordinates: Desa Rejosari, Kec. Belitang Jaya, Kab. OKU Timur, Sumsel
            'latitude' => '-4.1639',
            'longitude' => '104.6821',
            'elevation' => '52 Mdpl',
            'map_zoom' => '14',
            'geotag_label' => 'Kantor Pemerintah Desa Rejosari',
            'border_north' => 'Desa Girimulyo',
            'border_east' => 'Desa Rejosari Jaya',
            'border_south' => 'Desa Gedung Rejo',
            'border_west' => 'Desa Argomulyo',
            'social_facebook' => 'https://facebook.com',
            'social_instagram' => 'https://instagram.com',
            'social_youtube' => 'https://youtube.com',
            'social_tiktok' => 'https://tiktok.com',
            'meta_description' => 'Portal resmi Pemerintah Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur, Provinsi Sumatera Selatan. Layanan surat online, berita desa, data monografi, transparansi APBDes, dan Lapak UMKM.',
        ];
    }

    /**
     * Get all settings merged with defaults.
     *
     * @return array<string, string>
     */
    public static function allSettings(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('settings')) {
                return $defaults;
            }

            $stored = Cache::remember('portal_site_settings', 300, function (): array {
                return self::query()->pluck('value', 'key')->map(fn ($v) => (string) ($v ?? ''))->all();
            });

            return array_merge($defaults, $stored);
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function getValue(string $key, ?string $default = null): string
    {
        $all = self::allSettings();

        return $all[$key] ?? ($default ?? '');
    }

    public static function setMany(array $pairs, string $group = 'general'): void
    {
        foreach ($pairs as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => is_null($value) ? '' : (string) $value, 'group' => $group]
            );
        }

        Cache::forget('portal_site_settings');
    }
}
