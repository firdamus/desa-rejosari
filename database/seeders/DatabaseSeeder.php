<?php

namespace Database\Seeders;

use App\Models\Apbdes;
use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Kegiatan;
use App\Models\Monografi;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\Product;
use App\Models\SaranMasukan;
use App\Models\Setting;
use App\Models\SuratRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::updateOrCreate(
            ['email' => 'admin@rejosari.desa.id'],
            [
                'name' => 'Administrator Desa Rejosari',
                'username' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Default Village Settings (Desa Rejosari, Kec. Belitang Jaya, Kab. OKU Timur, Sumatera Selatan)
        foreach (Setting::defaults() as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'general']
            );
        }

        // Hero Slides (Beranda)
        $heroSlides = [
            [
                'tag' => 'SELAMAT DATANG',
                'title' => 'Kantor Desa Rejosari',
                'subtitle' => 'Pemerintah Desa Rejosari terus berupaya meningkatkan pelayanan publik dan infrastruktur demi mendukung kesejahteraan warga Kecamatan Belitang Jaya.',
                'image' => '/images/kantor-desa-rejosari-baru.jpg',
                'link_url' => '/berita',
                'link_label' => 'Baca Berita Desa',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'tag' => 'IKON DESA',
                'title' => 'Tugu Rejosari Mertapah',
                'subtitle' => 'Penanda identitas dan kebanggaan warga Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur.',
                'image' => '/images/tugu-rejosari-mertapah.jpg',
                'link_url' => '/tentang/profil-sejarah',
                'link_label' => 'Lihat Profil Desa',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'tag' => 'KEAGAMAAN',
                'title' => 'Masjid Darussalam Desa Rejosari',
                'subtitle' => 'Pusat kegiatan keagamaan dan kerukunan umat di Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur.',
                'image' => '/images/masjid-darussalam.jpg',
                'link_url' => '/tentang/galeri',
                'link_label' => 'Jelajahi Galeri',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($heroSlides as $slide) {
            HeroSlide::updateOrCreate(['title' => $slide['title']], $slide);
        }

        // Banners (Info Terkini)
        $banners = [
            [
                'slug' => 'banner-1',
                'title' => 'Musdesus Sepakati Pembentukan Koperasi Desa Merah Putih',
                'description' => 'Musyawarah Desa Khusus (Musdesus) Desa Rejosari menyepakati sosialisasi dan pembentukan Koperasi Desa Merah Putih bersama unsur TNI, Polri, dan tokoh masyarakat.',
                'content' => "Musyawarah Desa Khusus (Musdesus) yang digelar di Balai Desa Rejosari resmi menyepakati pembentukan Koperasi Desa Merah Putih sebagai wadah penguatan ekonomi kerakyatan.\n\nForum ini dihadiri perangkat desa, BPD, Babinsa, Bhabinkamtibmas, serta perwakilan masyarakat dari Dusun 1 hingga Dusun 6. Melalui koperasi ini, warga diharapkan memperoleh kemudahan akses permodalan usaha, pemasaran hasil pertanian, serta penguatan ketahanan pangan desa.",
                'image' => '/images/musdesus-koperasi-merah-putih.jpg',
                'release_date' => '25 Juni 2026',
                'is_featured' => true,
                'tag' => 'UTAMA',
            ],
            [
                'slug' => 'banner-2',
                'title' => 'Sarana Air Bersih Sumur Bor dan Tower Air Resmi Diresmikan',
                'description' => 'Pemerintah Desa Rejosari meresmikan pembangunan sumur bor dan tower penampung air bersih untuk meningkatkan akses air layak bagi warga.',
                'content' => "Pembangunan sarana air bersih berupa sumur bor dan tower penampung resmi beroperasi untuk melayani kebutuhan harian warga Desa Rejosari.\n\nProgram Pembangunan Infrastruktur Perumahan Desa (PIPD) ini diharapkan menjamin ketersediaan air bersih yang aman, terutama saat musim kemarau.",
                'image' => '/images/peresmian-sumur-bor.jpg',
                'release_date' => '08 Juni 2026',
                'is_featured' => false,
                'tag' => 'INFRASTRUKTUR',
            ],
            [
                'slug' => 'banner-3',
                'title' => 'Pembangunan Jalan Usaha Tani Kawasan Perkebunan Karet',
                'description' => 'Proyek jalan usaha tani sepanjang jalur perkebunan karet dikerjakan menggunakan Dana Desa (APBN) untuk mempermudah akses angkut hasil panen warga.',
                'content' => "Pemerintah Desa Rejosari merealisasikan pembangunan Jalan Usaha Tani sepanjang jalur perkebunan karet warga dengan dukungan Dana Desa.\n\nAkses jalan yang lebih memadai akan mempercepat distribusi hasil panen perkebunan dan persawahan serta menekan biaya angkut bagi para petani.",
                'image' => '/images/proyek-jalan-usaha-tani.jpg',
                'release_date' => '20 Juni 2026',
                'is_featured' => false,
                'tag' => 'PEMBANGUNAN',
            ],
            [
                'slug' => 'banner-4',
                'title' => 'Verifikasi Sertifikasi Ketahanan Pangan Desa',
                'description' => 'Tim Pemerintah Desa bersama Babinsa dan Bhabinkamtibmas melakukan verifikasi lapangan program Sertifikasi Ketahanan Pangan Desa Rejosari.',
                'content' => "Tim gabungan Pemerintah Desa Rejosari bersama Babinsa dan Bhabinkamtibmas melakukan verifikasi lapangan terhadap sarana peternakan dan ketahanan pangan rumah tangga warga.\n\nLangkah ini memastikan setiap bantuan dan program ketahanan pangan desa tepat sasaran serta berkelanjutan.",
                'image' => '/images/sertifikasi-ketahanan-pangan.jpg',
                'release_date' => '18 Juni 2026',
                'is_featured' => false,
                'tag' => 'PANGAN',
            ],
            [
                'slug' => 'banner-5',
                'title' => 'Semarak Lomba Ternak Kambing Warga Rejosari',
                'description' => 'Puluhan peternak dari Dusun 1 sampai Dusun 6 unjuk kambing dan domba terbaik dalam lomba ternak di halaman Kantor Desa Rejosari.',
                'content' => "Lomba Ternak Kambing dan Domba Desa Rejosari berlangsung meriah dengan partisipasi peternak dari seluruh dusun.\n\nSelain mempererat silaturahmi antar peternak, kegiatan ini menjadi sarana edukasi pemeliharaan ternak sehat dan produktif.",
                'image' => '/images/lomba-ternak-kambing.jpg',
                'release_date' => '15 Juni 2026',
                'is_featured' => false,
                'tag' => 'PERTANIAN',
            ],
            [
                'slug' => 'banner-6',
                'title' => 'Peringatan HUT Kemerdekaan RI Pemdes Rejosari',
                'description' => 'Seluruh perangkat dan aparat Desa Rejosari memperingati Hari Ulang Tahun Kemerdekaan Republik Indonesia dengan semangat gotong royong.',
                'content' => "Pemerintah Desa Rejosari bersama BPD, Karang Taruna, dan warga masyarakat menggelar rangkaian upacara serta lomba rakyat dalam rangka memperingati Hari Kemerdekaan Republik Indonesia.",
                'image' => '/images/hut-ri-77-pemdes.jpg',
                'release_date' => '10 Juni 2026',
                'is_featured' => false,
                'tag' => 'BUDAYA',
            ],
            [
                'slug' => 'banner-7',
                'title' => 'Peninjauan Pembangunan TPT Dusun 1',
                'description' => 'Forkopimcam bersama Pemerintah Desa meninjau langsung progres pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 1 menggunakan Dana Desa.',
                'content' => "Pembangunan Tembok Penahan Tanah (TPT) di Dusun 1 ditinjau langsung oleh Forkopimcam Belitang Jaya dan Pemerintah Desa Rejosari guna memastikan kesesuaian dengan Rencana Anggaran Biaya (RAB).",
                'image' => '/images/rab-tpt-dusun1.jpg',
                'release_date' => '28 Mei 2026',
                'is_featured' => false,
                'tag' => 'PEMBANGUNAN',
            ],
            [
                'slug' => 'banner-8',
                'title' => 'Gotong Royong Pembangunan Jalan Rabat Beton',
                'description' => 'Warga bersama Pemerintah Desa Rejosari bergotong royong menyelesaikan pembangunan jalan rabat beton yang didanai oleh Dana Desa.',
                'content' => "Semangat gotong royong masyarakat Desa Rejosari terwujud dalam pengerjaan jalan rabat beton penghubung antar dusun demi kelancaran aktivitas ekonomi dan pendidikan warga.",
                'image' => '/images/proyek-jalan-rabat-beton-2021.jpg',
                'release_date' => '22 Mei 2026',
                'is_featured' => false,
                'tag' => 'PEMBANGUNAN',
            ],
        ];
        foreach ($banners as $item) {
            Banner::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Berita Desa
        $beritas = [
            [
                'slug' => 'news-1',
                'title' => 'Pembangunan Jalan Usaha Tani Perkebunan Karet Resmi Dimulai',
                'description' => 'Program Pembangunan dan Pemberdayaan Masyarakat Desa (P3MD) merealisasikan pembangunan jalan usaha tani sepanjang kawasan perkebunan karet warga guna mempermudah akses angkut hasil panen.',
                'content' => "Pemerintah Desa Rejosari resmi memulai pembangunan Jalan Usaha Tani yang membentang di sepanjang kawasan perkebunan karet warga. Proyek ini bersumber dari Dana Desa (APBN) dengan volume pengerjaan 0,10 x 0,75 x 465 x 2 meter dan total anggaran sebesar Rp 156.278.150.\n\nKepala Desa Rejosari, Bapak Sriono, didampingi Sekretaris Desa Bapak Sudarno turun langsung meninjau lokasi bersama Babinsa dan Bhabinkamtibmas setempat. Peninjauan ini merupakan bagian dari pengawasan bersama agar kualitas pekerjaan sesuai dengan spesifikasi teknis yang telah ditetapkan.\n\n\"Jalan usaha tani ini sangat dinantikan warga, khususnya petani karet, karena selama ini akses menuju kebun cukup sulit dilalui saat musim hujan,\" ujar Bapak Sriono di sela peninjauan lokasi proyek.\n\nWarga bergotong royong membantu proses pengecoran menggunakan gerobak dorong, sementara aparat keamanan turut memastikan kelancaran dan ketertiban selama pekerjaan berlangsung. Proyek ini ditargetkan rampung dalam waktu dekat dan akan langsung dimanfaatkan warga untuk mempercepat distribusi hasil perkebunan.",
                'image' => '/images/proyek-jalan-usaha-tani.jpg',
                'published_date' => '20 Juni 2026',
                'category' => 'Pembangunan',
                'author' => 'Kasi Pembangunan',
                'views' => 312,
            ],
            [
                'slug' => 'news-2',
                'title' => 'Tim Pemdes dan TNI-Polri Verifikasi Sertifikasi Ketahanan Pangan',
                'description' => 'Pemerintah Desa Rejosari bersama Babinsa dan Bhabinkamtibmas melakukan verifikasi lapangan terhadap kandang ternak warga dalam rangka program Sertifikasi Ketahanan Pangan.',
                'content' => "Dalam rangka mendukung program Sertifikasi Ketahanan Pangan, tim gabungan dari Pemerintah Desa Rejosari, Babinsa, dan Bhabinkamtibmas melakukan verifikasi langsung ke sejumlah kandang ternak milik warga.\n\nVerifikasi ini bertujuan memastikan kelayakan sarana peternakan warga sebagai bagian dari upaya penguatan ketahanan pangan tingkat desa, khususnya pada sektor peternakan mandiri rumah tangga.\n\nKepala Desa Rejosari, Bapak Sriono, menyampaikan bahwa program sertifikasi ini penting untuk mendorong warga agar lebih tertib dalam pengelolaan kandang ternak sekaligus mendukung kemandirian pangan protein hewani di tingkat desa.\n\nKegiatan ini turut melibatkan perangkat desa dan tokoh masyarakat setempat, sebagai bentuk sinergi lintas sektor dalam mewujudkan Desa Rejosari yang tangguh pangan.",
                'image' => '/images/sertifikasi-ketahanan-pangan.jpg',
                'published_date' => '18 Juni 2026',
                'category' => 'Pertanian',
                'author' => 'Kasi Pemerintahan',
                'views' => 198,
            ],
            [
                'slug' => 'news-3',
                'title' => 'Semarak Lomba Ternak Kambing Warga Rejosari',
                'description' => 'Puluhan peternak dari Dusun 1 hingga Dusun 6 ikut ambil bagian dalam lomba ternak kambing dan domba yang digelar di halaman Kantor Desa Rejosari.',
                'content' => "Halaman Kantor Desa Rejosari dipenuhi warga yang antusias mengikuti Lomba Ternak Kambing dan Domba. Kegiatan ini diikuti oleh puluhan peternak dari enam dusun yang membawa hewan ternak terbaik mereka untuk dinilai oleh tim juri dari perangkat desa.\n\nPenilaian lomba mencakup aspek kesehatan, bobot badan, serta perawatan hewan ternak sehari-hari. Setiap peserta diberi nomor urut sebagai identitas penilaian, dengan tiga besar terbaik memperoleh apresiasi dari Pemerintah Desa Rejosari.\n\nKegiatan ini digagas untuk memacu semangat warga dalam beternak secara mandiri sekaligus menjadi ajang silaturahmi antar peternak di seluruh dusun. Pemerintah Desa berharap kegiatan serupa dapat menjadi agenda rutin tahunan guna mendorong sektor peternakan sebagai salah satu penopang ekonomi keluarga.",
                'image' => '/images/lomba-ternak-kambing.jpg',
                'published_date' => '15 Juni 2026',
                'category' => 'Pertanian',
                'author' => 'Admin Desa',
                'views' => 256,
            ],
            [
                'slug' => 'news-4',
                'title' => 'Verifikasi Lapangan Pembangunan Jalan Aspal Desa',
                'description' => 'Petugas Pemerintah Desa Rejosari melakukan pengukuran dan verifikasi hasil pengerjaan pembangunan jalan aspal desa sesuai Rencana Anggaran Biaya (RAB).',
                'content' => "Petugas dari Pemerintah Desa Rejosari melaksanakan verifikasi dan pengukuran lapangan atas hasil pembangunan jalan aspal desa yang telah selesai dikerjakan. Kegiatan ini dilakukan untuk memastikan volume dan kualitas pekerjaan sesuai dengan Rencana Anggaran Biaya (RAB) yang telah ditetapkan.\n\nPengukuran dilakukan secara detail pada setiap segmen jalan menggunakan alat ukur manual, didampingi langsung oleh perangkat desa yang membawa dokumen RAB sebagai acuan pembanding di lapangan.\n\nPembangunan jalan aspal ini merupakan salah satu prioritas pembangunan infrastruktur Desa Rejosari untuk meningkatkan konektivitas antar wilayah serta mendukung kelancaran mobilitas dan perekonomian warga.",
                'image' => '/images/pengukuran-jalan-desa.jpg',
                'published_date' => '12 Juni 2026',
                'category' => 'Pembangunan',
                'author' => 'Kasi Pembangunan',
                'views' => 187,
            ],
            [
                'slug' => 'news-5',
                'title' => 'Sarana Air Bersih Sumur Bor dan Tower Air Resmi Diresmikan',
                'description' => 'Pemerintah Desa Rejosari meresmikan pembangunan sumur bor dan tower penampung air bersih guna meningkatkan akses air layak bagi warga di Kecamatan Belitang Jaya.',
                'content' => "Sarana air bersih berupa sumur bor lengkap dengan tower penampung air resmi diresmikan oleh Pemerintah Desa Rejosari bersama unsur Forkopimcam Kecamatan Belitang Jaya. Peresmian ditandai dengan uji coba aliran air langsung dari kran yang telah terpasang.\n\nPembangunan sarana air bersih ini merupakan bagian dari program Pembangunan Infrastruktur Perumahan Desa (PIPD) yang bertujuan untuk memenuhi kebutuhan air bersih warga, khususnya pada musim kemarau.\n\nKepala Desa Rejosari, Bapak Sriono, menyampaikan apresiasi kepada seluruh pihak yang terlibat dalam proses pembangunan, mulai dari perencanaan hingga pelaksanaan di lapangan. \"Semoga sarana ini bisa terus dijaga dan dimanfaatkan sebaik-baiknya oleh warga,\" ujarnya.",
                'image' => '/images/peresmian-sumur-bor.jpg',
                'published_date' => '08 Juni 2026',
                'category' => 'Pembangunan',
                'author' => 'Sekretariat',
                'views' => 234,
            ],
            [
                'slug' => 'news-6',
                'title' => 'Musyawarah Desa Khusus Bentuk Koperasi Desa Merah Putih',
                'description' => 'Desa Rejosari menggelar Musyawarah Desa Khusus (Musdesus) sosialisasi dan pembentukan Koperasi Desa Merah Putih, dihadiri unsur TNI, Polri, dan tokoh masyarakat.',
                'content' => "Balai Desa Rejosari menjadi tempat berlangsungnya Musyawarah Desa Khusus (Musdesus) dengan agenda sosialisasi dan pembentukan Koperasi Desa Merah Putih. Kegiatan ini dihadiri oleh perangkat desa, Babinsa, Bhabinkamtibmas, tokoh masyarakat, hingga perwakilan warga dari seluruh dusun.\n\nDalam forum tersebut dipaparkan materi mengenai peran koperasi sebagai penggerak perekonomian bangsa serta manfaat yang akan diperoleh warga melalui keanggotaan Koperasi Desa Merah Putih, mulai dari akses permodalan hingga pemasaran hasil pertanian.\n\nKepala Desa Rejosari, Bapak Sriono, menyampaikan bahwa pembentukan koperasi ini diharapkan mampu memperkuat kemandirian ekonomi warga desa. \"Koperasi ini nantinya menjadi wadah bersama untuk kesejahteraan seluruh warga Rejosari,\" ungkapnya di hadapan peserta musyawarah.\n\nMusyawarah ini menjadi langkah awal sebelum proses legalisasi dan penyusunan struktur pengurus Koperasi Desa Merah Putih Rejosari.",
                'image' => '/images/musdesus-koperasi-merah-putih.jpg',
                'published_date' => '25 Juni 2026',
                'category' => 'Pemerintahan',
                'author' => 'Sekretariat',
                'views' => 275,
            ],
            [
                'slug' => 'news-7',
                'title' => 'Fogging Pencegahan DBD Digelar di Lapangan Desa',
                'description' => 'Tim kesehatan bersama perangkat desa melaksanakan pengasapan (fogging) di lapangan desa dan area permukiman guna mencegah penyebaran nyamuk penyebab Demam Berdarah Dengue (DBD).',
                'content' => "Sebagai langkah antisipasi penyebaran Demam Berdarah Dengue (DBD), Pemerintah Desa Rejosari bersama tim kesehatan melaksanakan kegiatan pengasapan atau fogging di area lapangan desa dan permukiman warga sekitar masjid.\n\nKegiatan yang dilakukan menggunakan alat semprot fogging portabel ini menyasar titik-titik yang berpotensi menjadi sarang nyamuk, terutama menjelang pergantian musim. Petugas melakukan penyemprotan secara menyeluruh di area terbuka maupun sela-sela pemukiman.\n\nPerangkat desa mengimbau warga untuk tetap menjaga kebersihan lingkungan masing-masing serta menerapkan gerakan 3M (menguras, menutup, mengubur) sebagai upaya pencegahan DBD yang berkelanjutan, tidak hanya mengandalkan kegiatan fogging semata.",
                'image' => '/images/fogging-dbd.jpg',
                'published_date' => '02 Juni 2026',
                'category' => 'Kesehatan',
                'author' => 'Humas Desa',
                'views' => 163,
            ],
            [
                'slug' => 'news-8',
                'title' => 'Peninjauan Pembangunan TPT Dusun 1 oleh Forkopimcam',
                'description' => 'Forkopimcam bersama Pemerintah Desa Rejosari meninjau langsung progres pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 1 yang dibiayai melalui Dana Desa.',
                'content' => "Forum Koordinasi Pimpinan Kecamatan (Forkopimcam) bersama Pemerintah Desa Rejosari melakukan peninjauan langsung ke lokasi pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 1. Proyek dengan volume 7,5 x 0,4 x 3 meter ini menggunakan anggaran Dana Desa (APBN) sebesar Rp 19.716.900.\n\nPeninjauan turut dihadiri oleh unsur TNI, Polri, dan perangkat desa untuk memastikan pekerjaan berjalan sesuai dengan Rencana Anggaran Biaya (RAB) yang telah ditetapkan sebelumnya.\n\nPembangunan TPT ini bertujuan mencegah longsor dan menjaga stabilitas tanah di sekitar jalan desa, sehingga jalur akses warga tetap aman dan tidak mudah rusak akibat pergerakan tanah, khususnya saat musim hujan.",
                'image' => '/images/rab-tpt-dusun1.jpg',
                'published_date' => '28 Mei 2026',
                'category' => 'Pembangunan',
                'author' => 'Kasi Pembangunan',
                'views' => 201,
            ],
        ];
        foreach ($beritas as $item) {
            Berita::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Pejabat Desa (local SVG avatars, dynamic period & quote)
        $pejabats = [
            [
                'slug' => 'pejabat-1',
                'name' => 'Bapak Sriono',
                'position' => 'Kepala Desa Rejosari',
                'period' => '2021 – 2029',
                'type' => 'Pimpinan',
                'image' => '/images/avatars/pejabat-1.svg',
                'contact' => '+62 811-2345-001',
                'email' => 'sriono@rejosari.desa.id',
                'profile' => 'Memimpin penyelenggaraan pemerintahan Desa Rejosari, menetapkan kebijakan strategis pembangunan, serta menjadi penanggung jawab utama pengelolaan Anggaran Pendapatan dan Belanja Desa (APBDes).',
                'quote' => 'Bersatu untuk satu tujuan: membangun Desa Rejosari yang transparan, mandiri, dan sejahtera bagi seluruh warga.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'pejabat-2',
                'name' => 'Bapak Sudarno',
                'position' => 'Sekretaris Desa',
                'period' => '2021 – 2029',
                'type' => 'Pimpinan',
                'image' => '/images/avatars/pejabat-2.svg',
                'contact' => '+62 811-2345-002',
                'email' => 'sudarno@rejosari.desa.id',
                'profile' => 'Bertanggung jawab atas manajemen administrasi dan tata usaha pemerintahan desa, koordinasi antar perangkat desa, serta penyusunan rancangan peraturan dan regulasi desa.',
                'quote' => 'Administrasi yang tertib adalah fondasi pelayanan publik yang cepat, tepat, dan akuntabel.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'pejabat-3',
                'name' => 'Bapak Agus Trihartanto',
                'position' => 'Bendahara Desa',
                'period' => '2021 – 2029',
                'type' => 'Kasi / Kaur',
                'image' => '/images/avatars/pejabat-3.svg',
                'contact' => '+62 811-2345-003',
                'email' => 'agus@rejosari.desa.id',
                'profile' => 'Mengelola pembukuan dan administrasi keuangan desa berbasis Siskeudes secara akuntabel, memastikan penyaluran dana desa tepat guna dan tepat sasaran.',
                'quote' => 'Setiap rupiah anggaran desa adalah amanah rakyat yang wajib dikelola secara terbuka dan bertanggung jawab.',
                'sort_order' => 3,
            ],
            [
                'slug' => 'pejabat-4',
                'name' => 'Bapak Santoso',
                'position' => 'Kepala Urusan Pembangunan (Kaur Pembangunan)',
                'period' => '2021 – 2029',
                'type' => 'Kasi / Kaur',
                'image' => '/images/avatars/pejabat-4.svg',
                'contact' => '+62 811-2345-004',
                'email' => 'santoso@rejosari.desa.id',
                'profile' => 'Merencanakan, mengawasi, dan mengevaluasi seluruh kegiatan pembangunan infrastruktur fisik desa agar berjalan tepat mutu, tepat waktu, dan tepat anggaran.',
                'quote' => 'Infrastruktur desa yang kokoh membuka akses ekonomi dan memperlancar aktivitas warga setiap hari.',
                'sort_order' => 4,
            ],
            [
                'slug' => 'pejabat-5',
                'name' => 'Bapak Lukman',
                'position' => 'Kepala Dusun 1',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-5.svg',
                'contact' => '+62 811-2345-005',
                'email' => 'lukman@rejosari.desa.id',
                'profile' => 'Mengoordinasikan ketertiban, keamanan siskamling, dan pemutakhiran data kependudukan untuk wilayah Dusun 1.',
                'quote' => 'Kerukunan warga Dusun 1 adalah kekuatan utama dalam menjaga lingkungan yang aman dan nyaman.',
                'sort_order' => 5,
            ],
            [
                'slug' => 'pejabat-6',
                'name' => 'Bapak Sukijan',
                'position' => 'Kepala Dusun 2',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-6.svg',
                'contact' => '+62 811-2345-006',
                'email' => 'sukijan@rejosari.desa.id',
                'profile' => 'Mengoordinasikan kegiatan kemasyarakatan, gotong-royong, dan penyaluran program bantuan desa di wilayah Dusun 2.',
                'quote' => 'Dengan semangat gotong royong, setiap pekerjaan di Dusun 2 dapat kita selesaikan bersama.',
                'sort_order' => 6,
            ],
            [
                'slug' => 'pejabat-7',
                'name' => 'Bapak Suyono',
                'position' => 'Kepala Dusun 3',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-7.svg',
                'contact' => '+62 811-2345-007',
                'email' => 'suyono@rejosari.desa.id',
                'profile' => 'Memimpin wilayah Dusun 3 dengan fokus pada keamanan lingkungan, mediasi warga, dan pendataan kebutuhan sosial masyarakat.',
                'quote' => 'Mendengar aspirasi warga secara langsung adalah cara terbaik menghadirkan solusi di tingkat dusun.',
                'sort_order' => 7,
            ],
            [
                'slug' => 'pejabat-8',
                'name' => 'Bapak Warjimanto',
                'position' => 'Kepala Dusun 4',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-8.svg',
                'contact' => '+62 811-2345-008',
                'email' => 'warjimanto@rejosari.desa.id',
                'profile' => 'Mengelola wilayah Dusun 4, koordinasi kegiatan RT/RW, serta penggerak kegiatan musyawarah dan gotong-royong dusun.',
                'quote' => 'Musyawarah dan mufakat menjadi pegangan kami dalam membangun Dusun 4 secara merata.',
                'sort_order' => 8,
            ],
            [
                'slug' => 'pejabat-9',
                'name' => 'Bapak Sumardi',
                'position' => 'Kepala Dusun 5',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-9.svg',
                'contact' => '+62 811-2345-009',
                'email' => 'sumardi@rejosari.desa.id',
                'profile' => 'Memimpin Dusun 5 dengan fokus pada pemutakhiran data warga, penyaluran bantuan sosial, dan koordinasi kegiatan lingkungan.',
                'quote' => 'Pelayanan dusun yang sigap dan ramah menghadirkan rasa tenang bagi seluruh keluarga di Dusun 5.',
                'sort_order' => 9,
            ],
            [
                'slug' => 'pejabat-10',
                'name' => 'Bapak M. Soim',
                'position' => 'Kepala Dusun 6',
                'period' => '2021 – 2029',
                'type' => 'Kepala Dusun',
                'image' => '/images/avatars/pejabat-10.svg',
                'contact' => '+62 811-2345-010',
                'email' => 'soim@rejosari.desa.id',
                'profile' => 'Mengoordinasikan ketertiban, kerukunan warga, dan pendampingan program pemberdayaan masyarakat di wilayah Dusun 6.',
                'quote' => 'Kebersamaan warga Dusun 6 adalah modal terbesar untuk mewujudkan desa yang maju dan harmonis.',
                'sort_order' => 10,
            ],
        ];
        foreach ($pejabats as $item) {
            Pejabat::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Kegiatan Desa (100% Desa Rejosari, Kec. Belitang Jaya)
        $kegiatans = [
            [
                'title' => 'Musyawarah Rencana Pembangunan Desa (Musrenbangdes)',
                'date' => '15 Juni 2026',
                'time' => '09:00 - 13:00 WIB',
                'location' => 'Aula Kantor Desa Rejosari',
                'description' => 'Penyusunan Rencana Kerja Pemerintah Desa (RKPDes) anggaran tahun berikutnya dengan menerima usulan langsung dari RT/RW, Kepala Dusun 1–6, tokoh masyarakat, dan perwakilan pemuda.',
                'organizer' => 'Badan Permusyawaratan Desa (BPD)',
                'status' => 'Akan Datang',
            ],
            [
                'title' => 'Kerja Bakti Massal & Fogging Pencegahan DBD',
                'date' => '10 Juni 2026',
                'time' => '07:00 - 10:30 WIB',
                'location' => 'Seluruh Wilayah Dusun 1–6 Desa Rejosari',
                'description' => 'Membersihkan saluran irigasi dan parit tersumbat, menimbun genangan air, serta melakukan pengasapan (fogging) massal guna mencegah penularan nyamuk Demam Berdarah memasuki musim pancaroba.',
                'organizer' => 'Kader Swadaya & Karang Taruna',
                'status' => 'Akan Datang',
            ],
            [
                'title' => 'Sosialisasi Program Pertanian Cerdas Iklim (Climate-Smart)',
                'date' => '08 Juni 2026',
                'time' => '09:00 - 12:00 WIB',
                'location' => 'Balai Dusun 1 Desa Rejosari',
                'description' => 'Edukasi pengelolaan irigasi persawahan Belitang, penggunaan pupuk organik cair buatan mandiri, dan integrasi penanaman sela untuk menjaga produktivitas lahan pertanian.',
                'organizer' => 'BPP Belitang Jaya & Gapoktan Rejosari',
                'status' => 'Sedang Berlangsung',
            ],
            [
                'title' => 'Pekan Imunisasi Nasional (PIN) Balita & Ibu Hamil',
                'date' => '30 Mei 2026',
                'time' => '08:00 - 14:00 WIB',
                'location' => 'Posyandu Melati Dusun 2 Desa Rejosari',
                'description' => 'Pemberian vaksin polio tetes, vaksin campak rubela, pembagian vitamin A dosis tinggi untuk balita, serta penyuluhan gizi seimbang dan pencegahan stunting bagi ibu hamil.',
                'organizer' => 'Kader Posyandu & Bidan Desa Rejosari',
                'status' => 'Selesai',
            ],
        ];
        foreach ($kegiatans as $item) {
            Kegiatan::updateOrCreate(['title' => $item['title']], $item);
        }

        // Galeri Desa
        $galeris = [
            [
                'slug' => 'gal-1',
                'title' => 'Masjid Darussalam Desa Rejosari',
                'image' => '/images/masjid-darussalam.jpg',
                'category' => 'Fasilitas',
                'date' => '02 Juli 2026',
                'description' => 'Masjid Darussalam yang berlokasi di Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur menjadi pusat kegiatan keagamaan warga sekaligus salah satu ikon bangunan di lingkungan desa.',
            ],
            [
                'slug' => 'gal-2',
                'title' => 'Kantor Desa Rejosari',
                'image' => '/images/kantor-desa-rejosari-baru.jpg',
                'category' => 'Fasilitas',
                'date' => '02 Juli 2026',
                'description' => 'Kantor Desa Rejosari yang berlokasi di Kecamatan Belitang Jaya menjadi pusat pelayanan administrasi dan pemerintahan bagi seluruh warga desa, dengan slogan "Bersatu Untuk Satu Tujuan".',
            ],
            [
                'slug' => 'gal-3',
                'title' => 'Tugu Rejosari Mertapah',
                'image' => '/images/tugu-rejosari-mertapah.jpg',
                'category' => 'Pariwisata',
                'date' => '02 Juli 2026',
                'description' => 'Tugu Rejosari Mertapah berdiri kokoh di ruang terbuka desa sebagai penanda identitas dan kebanggaan warga, menjadi salah satu titik kumpul dan latar foto favorit warga sekitar.',
            ],
            [
                'slug' => 'gal-4',
                'title' => 'Peringatan HUT Kemerdekaan RI',
                'image' => '/images/hut-ri-77-pemdes.jpg',
                'category' => 'Budaya',
                'date' => '03 Juli 2026',
                'description' => 'Seluruh perangkat dan petugas Pemerintah Desa Rejosari berfoto bersama di depan gapura peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia di halaman kantor desa.',
            ],
            [
                'slug' => 'gal-5',
                'title' => 'Gotong Royong Pembangunan Jalan Rabat Beton',
                'image' => '/images/proyek-jalan-rabat-beton-2021.jpg',
                'category' => 'Kegiatan',
                'date' => '03 Juli 2026',
                'description' => 'Warga bersama Pemerintah Desa Rejosari bergotong royong menyelesaikan pembangunan jalan rabat beton yang didanai penuh melalui Dana Desa (APBN), sebagai wujud kebersamaan membangun desa.',
            ],
            [
                'slug' => 'gal-6',
                'title' => 'Lomba Ternak Kambing Warga Rejosari',
                'image' => '/images/lomba-ternak-kambing.jpg',
                'category' => 'Kegiatan',
                'date' => '15 Juni 2026',
                'description' => 'Warga dari berbagai dusun membawa kambing dan domba terbaik mereka untuk dinilai dalam Lomba Ternak yang digelar di halaman Kantor Desa Rejosari, mempererat silaturahmi antar peternak.',
            ],
            [
                'slug' => 'gal-7',
                'title' => 'Verifikasi Sertifikasi Ketahanan Pangan',
                'image' => '/images/sertifikasi-ketahanan-pangan.jpg',
                'category' => 'Kegiatan',
                'date' => '18 Juni 2026',
                'description' => 'Tim Pemerintah Desa bersama Babinsa dan Bhabinkamtibmas memasang label Sertifikasi Ketahanan Pangan pada kandang ternak warga yang telah memenuhi kriteria kelayakan.',
            ],
            [
                'slug' => 'gal-8',
                'title' => 'Sarana Air Bersih Sumur Bor Desa',
                'image' => '/images/peresmian-sumur-bor.jpg',
                'category' => 'Fasilitas',
                'date' => '08 Juni 2026',
                'description' => 'Sumur bor dan tower penampung air bersih hasil program Pembangunan Infrastruktur Perumahan Desa (PIPD) diresmikan untuk memenuhi kebutuhan air layak bagi warga Kecamatan Belitang Jaya.',
            ],
            [
                'slug' => 'gal-9',
                'title' => 'Musdesus Pembentukan Koperasi Merah Putih',
                'image' => '/images/musdesus-koperasi-merah-putih.jpg',
                'category' => 'Kegiatan',
                'date' => '25 Juni 2026',
                'description' => 'Suasana Musyawarah Desa Khusus (Musdesus) sosialisasi dan pembentukan Koperasi Desa Merah Putih di Balai Desa Rejosari yang dihadiri perangkat desa, TNI, Polri, dan tokoh masyarakat.',
            ],
        ];
        foreach ($galeris as $item) {
            Galeri::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Pelapak UMKM (100% Desa Rejosari, local SVG avatars)
        $pelapak1 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-1'],
            [
                'name' => 'Kelompok Tani Rejosari Mandiri',
                'phone' => '6281234567890',
                'address' => 'Dusun 1 RT 03/RW 01, Desa Rejosari, Belitang Jaya',
                'avatar' => '/images/avatars/pelapak-1.svg',
            ]
        );
        $pelapak2 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-2'],
            [
                'name' => 'Olahan Ibu Kreatif PKK Rejosari',
                'phone' => '6287754321000',
                'address' => 'Dusun 2 RT 02/RW 02, Desa Rejosari, Belitang Jaya',
                'avatar' => '/images/avatars/pelapak-2.svg',
            ]
        );
        $pelapak3 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-3'],
            [
                'name' => 'Karya Bambu Lestari (Bapak Yusuf)',
                'phone' => '6281987654321',
                'address' => 'Dusun 3 RT 01/RW 03, Desa Rejosari, Belitang Jaya',
                'avatar' => '/images/avatars/pelapak-3.svg',
            ]
        );

        // Produk Lapak Desa (100% local images, zero external hotlinks)
        $products = [
            [
                'slug' => 'prod-1',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Beras Organik Sehat Pandan Wangi',
                'price' => 18500,
                'unit' => 'kg',
                'is_available' => true,
                'description' => 'Beras organik poles premium hasil panen sawah irigasi Dusun 1 Desa Rejosari. Diolah tanpa pengawet, pemutih, maupun pewangi sintetis. Sangat pulen, harum khas pandan alami, dan aman dikonsumsi keluarga.',
                'image' => '/images/products/prod-beras.svg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-2',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Gula Semut Aren Asli Rejosari',
                'price' => 32000,
                'unit' => '500g',
                'is_available' => true,
                'description' => 'Gula aren kristal (gula semut) hasil sadapan nira alami dari kebun warga Desa Rejosari. Kering sempurna, mudah larut untuk campuran kopi, teh, bumbu dapur, maupun bahan kue tradisional.',
                'image' => '/images/products/prod-gula-aren.svg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-3',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Keripik Pisang Tanduk Karamel Renyah',
                'price' => 12000,
                'unit' => 'pax (150g)',
                'is_available' => true,
                'description' => 'Camilan keripik renyah berbahan pisang tanduk matang pohon pilihan dari kebun warga Rejosari. Diiris tipis, digoreng higienis, dan dibalut karamel aren tanpa pemanis buatan.',
                'image' => '/images/products/prod-keripik-pisang.svg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-4',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Kap Lampu Gantung Minimalis Anyaman Bambu',
                'price' => 145000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Kap lampu artistik buatan tangan dari anyaman bambu pilihan karya pengrajin Dusun 3 Desa Rejosari. Diolah anti jamur dan anti rayap dengan gaya interior modern yang hangat.',
                'image' => '/images/products/prod-lampu-bambu.svg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-5',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Besek Bambu Serbaguna Ramah Lingkungan',
                'price' => 3500,
                'unit' => 'pasang',
                'is_available' => true,
                'description' => 'Wadah kotak anyaman bambu berpenutup untuk kemasan makanan hantaran, katering nasi, maupun pembungkus daging qurban. Dipilah kokoh dan halus tanpa serpihan kasar.',
                'image' => '/images/products/prod-besek.svg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-6',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Minyak Kelapa Murni (VCO) Homemade',
                'price' => 45000,
                'unit' => 'botol (250ml)',
                'is_available' => false,
                'description' => 'Virgin Coconut Oil kualitas prima hasil perasan kelapa segar warga Rejosari yang diproses dingin tanpa pemanasan tinggi. Jernih, harum kelapa alami, dan kaya asam laurat.',
                'image' => '/images/products/prod-vco.svg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-7',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Benih Padi Organik Varietas Unggul Lokal',
                'price' => 28000,
                'unit' => 'kg',
                'is_available' => true,
                'description' => 'Benih padi bersertifikat hasil seleksi Kelompok Tani Rejosari Mandiri. Varietas adaptif kawasan Belitang yang tahan hama wereng dengan potensi hasil panen 7–9 ton per hektar.',
                'image' => '/images/products/prod-benih-padi.svg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-8',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Rak Buku Minimalis Anyaman Bambu Premium',
                'price' => 385000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Rak buku 3 susun handmade dari bambu pilihan berdiameter besar dengan finishing water-based lacquer ramah lingkungan. Ringan namun kokoh menopang beban hingga 15 kg.',
                'image' => '/images/products/prod-rak-bambu.svg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-9',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Tempe Kedelai Organik Segar Harian',
                'price' => 5000,
                'unit' => 'papan (250g)',
                'is_available' => true,
                'description' => 'Tempe segar produksi harian dari kedelai pilihan yang difermentasi secara higienis oleh pelaku UMKM Dusun 2 Rejosari. Tekstur padat, gurih, dan kaya protein nabati.',
                'image' => '/images/products/prod-tempe.svg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-10',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Pupuk Kompos Organik Padat Premium',
                'price' => 12000,
                'unit' => 'karung (5kg)',
                'is_available' => true,
                'description' => 'Kompos padat hasil fermentasi 45 hari dari campuran kotoran ternak, jerami padi, dan sisa organik. Kaya humus untuk menyuburkan lahan sawah, kebun karet, maupun tanaman pekarangan.',
                'image' => '/images/products/prod-kompos.svg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-11',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Kue Apem Tradisional Kukus',
                'price' => 2500,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Kue apem tradisional berbahan tepung beras lokal Rejosari, santan segar, dan gula aren asli. Tekstur lembut kenyal dengan aroma pandan alami, cocok untuk hajatan dan selamatan.',
                'image' => '/images/products/prod-apem.svg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-12',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Nampan Anyaman Bambu Dekoratif',
                'price' => 55000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Nampan saji bulat diameter 35 cm anyaman bambu pola tradisional karya pengrajin Dusun 3 Desa Rejosari dengan finishing natural oil yang halus dan tahan lama.',
                'image' => '/images/products/prod-nampan.svg',
                'category' => 'Kerajinan',
            ],
        ];
        foreach ($products as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Saran & Aspirasi Warga (100% Desa Rejosari)
        $sarans = [
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi@gmail.com',
                'category' => 'Saran',
                'message' => 'Mohon diadakan pelatihan pemasaran digital lanjutan untuk produk anyaman bambu dan UMKM warga Dusun 3 agar dapat menjangkau pasar lebih luas. Terima kasih Pemdes Rejosari!',
                'status' => 'Diproses',
                'response' => 'Terima kasih atas masukannya. Pemerintah Desa bersama Pokja UMKM sedang menyusun jadwal pelatihan pemasaran digital pada triwulan mendatang.',
                'responded_at' => now()->subDays(2),
                'submitted_date' => '07 Juni 2026',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.l@gmail.com',
                'category' => 'Aspirasi',
                'message' => 'Sangat mengapresiasi keaktifan ibu-ibu kader posyandu dan bidan desa yang mendampingi gizi tumbuh kembang balita kami di Dusun 2 hingga tuntas bebas stunting.',
                'status' => 'Selesai',
                'response' => 'Terima kasih atas apresiasinya, Ibu Dewi. Komitmen pencegahan stunting terus kami jaga di seluruh Posyandu Dusun 1 sampai Dusun 6.',
                'responded_at' => now()->subDays(4),
                'submitted_date' => '04 Juni 2026',
            ],
        ];
        foreach ($sarans as $item) {
            SaranMasukan::updateOrCreate(
                ['email' => $item['email'], 'message' => $item['message']],
                $item
            );
        }

        // Monografi Desa (100% konsisten 6 Dusun & Kec. Belitang Jaya OKU Timur)
        Monografi::updateOrCreate(
            ['section' => 'kependudukan'],
            [
                'data' => [
                    'totalPopulation' => 4824,
                    'totalKK' => 1248,
                    'maleCount' => 2450,
                    'femaleCount' => 2374,
                    'ageGroups' => [
                        ['name' => 'Balita (0-4 thn)', 'value' => 320],
                        ['name' => 'Anak-anak (5-14 thn)', 'value' => 640],
                        ['name' => 'Remaja/Pemuda (15-29 thn)', 'value' => 1150],
                        ['name' => 'Dewasa (30-59 thn)', 'value' => 2110],
                        ['name' => 'Lansia (60+ thn)', 'value' => 604],
                    ],
                    'religions' => [
                        ['name' => 'Islam', 'value' => 4510],
                        ['name' => 'Kristen', 'value' => 180],
                        ['name' => 'Katolik', 'value' => 90],
                        ['name' => 'Hindu', 'value' => 24],
                        ['name' => 'Buddha', 'value' => 20],
                    ],
                ],
            ]
        );

        Monografi::updateOrCreate(
            ['section' => 'sosial_ekonomi'],
            [
                'data' => [
                    'dusunDistribution' => [
                        ['name' => 'Dusun 1', 'populasi' => 894, 'kk' => 230],
                        ['name' => 'Dusun 2', 'populasi' => 842, 'kk' => 218],
                        ['name' => 'Dusun 3', 'populasi' => 810, 'kk' => 210],
                        ['name' => 'Dusun 4', 'populasi' => 788, 'kk' => 204],
                        ['name' => 'Dusun 5', 'populasi' => 760, 'kk' => 196],
                        ['name' => 'Dusun 6', 'populasi' => 730, 'kk' => 190],
                    ],
                    'jobDistribution' => [
                        ['name' => 'Petani & Pekebun', 'value' => 1840],
                        ['name' => 'Karyawan Swasta', 'value' => 920],
                        ['name' => 'Wiraswasta / UMKM', 'value' => 740],
                        ['name' => 'Buruh Harian Lepas', 'value' => 510],
                        ['name' => 'PNS & TNI/Polri', 'value' => 180],
                        ['name' => 'Belum/Tidak Bekerja', 'value' => 634],
                    ],
                    'educationDistribution' => [
                        ['name' => 'Tingkat SD/MI', 'value' => 1120],
                        ['name' => 'Tingkat SMP/MTs', 'value' => 1450],
                        ['name' => 'Tingkat SMA/SMK', 'value' => 1620],
                        ['name' => 'Diploma / S1 / S2', 'value' => 480],
                        ['name' => 'Tidak/Belum Sekolah', 'value' => 154],
                    ],
                    'healthWorkers' => [
                        ['role' => 'Dokter Umum', 'count' => 2, 'status' => 'Aktif di Pustu Rejosari'],
                        ['role' => 'Bidan Desa Terdaftar', 'count' => 4, 'status' => 'Siap Siaga 24 Jam'],
                        ['role' => 'Perawat Ahli Madya', 'count' => 6, 'status' => 'Layanan Kesehatan Warga'],
                        ['role' => 'Kader Posyandu Terlatih', 'count' => 30, 'status' => 'Aktif di 6 Dusun'],
                    ],
                ],
            ]
        );

        Monografi::updateOrCreate(
            ['section' => 'sarana_prasarana'],
            [
                'data' => [
                    'areaSize' => '412,5 Hektar',
                    'areaUsage' => [
                        ['type' => 'Sawah Irigasi & Pertanian', 'size' => '215 Ha'],
                        ['type' => 'Pemukiman Warga', 'size' => '108 Ha'],
                        ['type' => 'Perkebunan Karet & Campuran', 'size' => '55 Ha'],
                        ['type' => 'Fasilitas Umum & Jalan Desa', 'size' => '34,5 Ha'],
                    ],
                    'schools' => [
                        ['name' => 'PAUD Melati & TK Kartika Rejosari', 'type' => 'Pendidikan Anak Usia Dini', 'qty' => 3],
                        ['name' => 'SD Negeri Rejosari 1 & 2', 'type' => 'Sekolah Dasar', 'qty' => 2],
                        ['name' => 'Madrasah Ibtidaiyah Rejosari', 'type' => 'Pendidikan Dasar Islam', 'qty' => 1],
                        ['name' => 'SMP Negeri 1 Belitang Jaya', 'type' => 'Sekolah Menengah Pertama', 'qty' => 1],
                        ['name' => 'Pondok Pesantren Al-Hidayah Rejosari', 'type' => 'Pendidikan Keagamaan', 'qty' => 1],
                    ],
                    'healthFacilities' => [
                        ['name' => 'Puskesmas Pembantu (Pustu) Rejosari', 'type' => 'Layanan Primer', 'qty' => 1],
                        ['name' => 'Pos Kesehatan Desa (Poskesdes)', 'type' => 'Layanan Kesehatan Dasar', 'qty' => 1],
                        ['name' => 'Balai Posyandu Dusun 1–6', 'type' => 'Kesehatan Ibu & Anak', 'qty' => 6],
                        ['name' => 'Apotek & Toko Obat Desa', 'type' => 'Penyedia Obat', 'qty' => 1],
                    ],
                    'publicFacilities' => [
                        ['name' => 'Kantor Kepala Desa & Balai Desa Rejosari', 'category' => 'Administrasi', 'desc' => 'Pusat pelayanan administrasi pemerintahan desa yang ramah warga', 'status' => 'Aktif & Beroperasi'],
                        ['name' => 'Balai Dusun Bersama (Dusun 1–6)', 'category' => 'Kemasyarakatan', 'desc' => 'Tersedia di 6 Dusun untuk sarana musyawarah warga dan kegiatan sosial', 'status' => 'Aktif & Beroperasi'],
                        ['name' => 'Lapangan Desa & Sarana Olahraga', 'category' => 'Olahraga', 'desc' => 'Lapangan sepak bola dan gelanggang voli terbuka untuk masyarakat', 'status' => 'Aktif & Beroperasi'],
                        ['name' => 'Masjid Darussalam & 8 Mushola', 'category' => 'Peribadatan', 'desc' => 'Tersebar di seluruh dusun menunjang kegiatan keagamaan warga', 'status' => 'Aktif & Beroperasi'],
                        ['name' => 'Gereja Kristen Protestan Dusun 4', 'category' => 'Peribadatan', 'desc' => 'Fasilitas ibadah umat Kristiani di lingkungan Dusun 4 Desa Rejosari', 'status' => 'Aktif & Beroperasi'],
                        ['name' => 'Jalan Desa & Penghubung Antar Dusun', 'category' => 'Infrastruktur', 'desc' => '8,5 km jalan rabat beton + 4,2 km jalan aspal penghubung 6 dusun', 'status' => 'Baik & Terawat'],
                    ],
                ],
            ]
        );

        // Transparansi APBDes Tahun 2026
        $apbdesItems = [
            ['tahun' => 2026, 'kategori' => 'Pendapatan', 'uraian' => 'Dana Desa (APBN)', 'anggaran' => 1125000000, 'realisasi' => 980000000, 'keterangan' => 'Transfer Dana Desa dari Pemerintah Pusat', 'sort_order' => 1],
            ['tahun' => 2026, 'kategori' => 'Pendapatan', 'uraian' => 'Alokasi Dana Desa (ADD)', 'anggaran' => 540000000, 'realisasi' => 495000000, 'keterangan' => 'Alokasi dari APBD Kabupaten OKU Timur', 'sort_order' => 2],
            ['tahun' => 2026, 'kategori' => 'Pendapatan', 'uraian' => 'Pendapatan Asli Desa (PADes)', 'anggaran' => 85000000, 'realisasi' => 72500000, 'keterangan' => 'Hasil pengelolaan aset dan BUMDes Rejosari', 'sort_order' => 3],
            ['tahun' => 2026, 'kategori' => 'Pendapatan', 'uraian' => 'Bagi Hasil Pajak & Retribusi Daerah', 'anggaran' => 65000000, 'realisasi' => 58000000, 'keterangan' => 'Bagian dari pajak daerah Kabupaten OKU Timur', 'sort_order' => 4],

            ['tahun' => 2026, 'kategori' => 'Belanja', 'uraian' => 'Bidang Penyelenggaraan Pemerintahan Desa', 'anggaran' => 520000000, 'realisasi' => 482000000, 'keterangan' => 'Siltap perangkat desa, operasional kantor, dan layanan digital', 'sort_order' => 1],
            ['tahun' => 2026, 'kategori' => 'Belanja', 'uraian' => 'Bidang Pelaksanaan Pembangunan Desa', 'anggaran' => 745000000, 'realisasi' => 660000000, 'keterangan' => 'Jalan usaha tani, rabat beton, TPT Dusun 1, dan sumur bor', 'sort_order' => 2],
            ['tahun' => 2026, 'kategori' => 'Belanja', 'uraian' => 'Bidang Pembinaan Kemasyarakatan', 'anggaran' => 165000000, 'realisasi' => 148000000, 'keterangan' => 'Pembinaan Karang Taruna, PKK, LPMD, dan keagamaan', 'sort_order' => 3],
            ['tahun' => 2026, 'kategori' => 'Belanja', 'uraian' => 'Bidang Pemberdayaan Masyarakat', 'anggaran' => 215000000, 'realisasi' => 190000000, 'keterangan' => 'Ketahanan pangan, pelatihan UMKM, dan Koperasi Merah Putih', 'sort_order' => 4],
            ['tahun' => 2026, 'kategori' => 'Belanja', 'uraian' => 'Bidang Penanggulangan Bencana & Mendesak', 'anggaran' => 140000000, 'realisasi' => 112000000, 'keterangan' => 'BLT Dana Desa dan tanggap darurat lingkungan', 'sort_order' => 5],

            ['tahun' => 2026, 'kategori' => 'Pembiayaan', 'uraian' => 'SILPA Tahun Sebelumnya', 'anggaran' => 45000000, 'realisasi' => 45000000, 'keterangan' => 'Sisa Lebih Perhitungan Anggaran tahun sebelumnya', 'sort_order' => 1],
            ['tahun' => 2026, 'kategori' => 'Pembiayaan', 'uraian' => 'Penyertaan Modal BUMDes & Koperasi Desa', 'anggaran' => 75000000, 'realisasi' => 60000000, 'keterangan' => 'Penguatan modal unit usaha pertanian dan UMKM desa', 'sort_order' => 2],
        ];
        foreach ($apbdesItems as $apb) {
            Apbdes::updateOrCreate(
                ['tahun' => $apb['tahun'], 'kategori' => $apb['kategori'], 'uraian' => $apb['uraian']],
                $apb
            );
        }

        // Contoh Permohonan Layanan Surat Online
        SuratRequest::updateOrCreate(
            ['tracking_code' => 'SRT-2026-0001'],
            [
                'jenis_surat' => 'Surat Keterangan Domisili',
                'nama_pemohon' => 'Hendra Wijaya',
                'nik' => '1608171204950001',
                'no_hp' => '6281278901234',
                'dusun' => 'Dusun 1',
                'alamat' => 'Dusun 1 RT 02/RW 01, Desa Rejosari',
                'keperluan' => 'Persyaratan administrasi pembukaan rekening bank dan melamar pekerjaan.',
                'status' => 'Selesai',
                'nomor_surat' => '470/012/PEM-RJS/VI/2026',
                'catatan_admin' => 'Surat sudah ditandatangani Kepala Desa dan siap diambil di loket Kantor Desa Rejosari.',
            ]
        );
    }
}
