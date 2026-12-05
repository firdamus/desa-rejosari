<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Monografi;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\Product;
use App\Models\SaranMasukan;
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

        // Banners (Info Terkini)
        $banners = [
            [
                'slug' => 'banner-1',
                'title' => 'Musdesus Sepakati Pembentukan Koperasi Desa Merah Putih',
                'description' => 'Musyawarah Desa Khusus (Musdesus) Desa Rejosari menyepakati sosialisasi dan pembentukan Koperasi Desa Merah Putih bersama unsur TNI, Polri, dan tokoh masyarakat.',
                'image' => '/images/musdesus-koperasi-merah-putih.jpg',
                'release_date' => '25 Juni 2026',
                'is_featured' => true,
                'tag' => 'UTAMA',
            ],
            [
                'slug' => 'banner-2',
                'title' => 'Sarana Air Bersih Sumur Bor dan Tower Air Resmi Diresmikan',
                'description' => 'Pemerintah Desa Rejosari meresmikan pembangunan sumur bor dan tower penampung air bersih untuk meningkatkan akses air layak bagi warga.',
                'image' => '/images/peresmian-sumur-bor.jpg',
                'release_date' => '08 Juni 2026',
                'is_featured' => false,
                'tag' => 'INFRASTRUKTUR',
            ],
            [
                'slug' => 'banner-3',
                'title' => 'Pembangunan Jalan Usaha Tani Kawasan Perkebunan Karet',
                'description' => 'Proyek jalan usaha tani sepanjang jalur perkebunan karet dikerjakan menggunakan Dana Desa (APBN) untuk mempermudah akses angkut hasil panen warga.',
                'image' => '/images/proyek-jalan-usaha-tani.jpg',
                'release_date' => '20 Juni 2026',
                'is_featured' => false,
                'tag' => 'PEMBANGUNAN',
            ],
            [
                'slug' => 'banner-4',
                'title' => 'Verifikasi Sertifikasi Ketahanan Pangan Desa Tahun 2025',
                'description' => 'Tim Pemerintah Desa bersama Babinsa dan Bhabinkamtibmas melakukan verifikasi lapangan program Sertifikasi Ketahanan Pangan Desa Rejosari.',
                'image' => '/images/sertifikasi-ketahanan-pangan.jpg',
                'release_date' => '18 Juni 2026',
                'is_featured' => false,
                'tag' => 'PANGAN',
            ],
            [
                'slug' => 'banner-5',
                'title' => 'Semarak Lomba Ternak Kambing Warga Rejosari',
                'description' => 'Puluhan peternak dari berbagai dusun unjuk kambing dan domba terbaik dalam lomba ternak yang digelar di halaman Kantor Desa Rejosari.',
                'image' => '/images/lomba-ternak-kambing.jpg',
                'release_date' => '15 Juni 2026',
                'is_featured' => false,
                'tag' => 'PERTANIAN',
            ],
            [
                'slug' => 'banner-6',
                'title' => 'Peringatan HUT Kemerdekaan RI Ke-77 Pemdes Rejosari',
                'description' => 'Seluruh perangkat dan aparat Desa Rejosari berfoto bersama di gapura peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-77.',
                'image' => '/images/hut-ri-77-pemdes.jpg',
                'release_date' => '10 Juni 2026',
                'is_featured' => false,
                'tag' => 'BUDAYA',
            ],
            [
                'slug' => 'banner-7',
                'title' => 'Peninjauan Pembangunan TPT Dusun 01',
                'description' => 'Forkopimcam bersama Pemerintah Desa meninjau langsung progres pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 01 menggunakan Dana Desa.',
                'image' => '/images/rab-tpt-dusun1.jpg',
                'release_date' => '28 Mei 2026',
                'is_featured' => false,
                'tag' => 'PEMBANGUNAN',
            ],
            [
                'slug' => 'banner-8',
                'title' => 'Gotong Royong Pembangunan Jalan Rabat Beton',
                'description' => 'Warga bersama Pemerintah Desa Rejosari bergotong royong menyelesaikan pembangunan jalan rabat beton yang didanai penuh oleh Dana Desa.',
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
                'title' => 'Tim Pemdes dan TNI-Polri Verifikasi Sertifikasi Ketahanan Pangan 2025',
                'description' => 'Pemerintah Desa Rejosari bersama Babinsa dan Bhabinkamtibmas melakukan verifikasi lapangan terhadap kandang ternak warga dalam rangka program Sertifikasi Ketahanan Pangan Tahun Anggaran 2025.',
                'content' => "Dalam rangka mendukung program Sertifikasi Ketahanan Pangan Tahun Anggaran 2025, tim gabungan dari Pemerintah Desa Rejosari, Babinsa, dan Bhabinkamtibmas melakukan verifikasi langsung ke sejumlah kandang ternak milik warga.\n\nVerifikasi ini bertujuan memastikan kelayakan sarana peternakan warga sebagai bagian dari upaya penguatan ketahanan pangan tingkat desa, khususnya pada sektor peternakan mandiri rumah tangga.\n\nKepala Desa Rejosari, Bapak Sriono, menyampaikan bahwa program sertifikasi ini penting untuk mendorong warga agar lebih tertib dalam pengelolaan kandang ternak sekaligus mendukung kemandirian pangan protein hewani di tingkat desa.\n\nKegiatan ini turut melibatkan perangkat desa dan tokoh masyarakat setempat, sebagai bentuk sinergi lintas sektor dalam mewujudkan Desa Rejosari yang tangguh pangan.",
                'image' => '/images/sertifikasi-ketahanan-pangan.jpg',
                'published_date' => '18 Juni 2026',
                'category' => 'Pertanian',
                'author' => 'Kasi Pemerintahan',
                'views' => 198,
            ],
            [
                'slug' => 'news-3',
                'title' => 'Semarak Lomba Ternak Kambing Warga Rejosari',
                'description' => 'Puluhan peternak dari berbagai dusun ikut ambil bagian dalam lomba ternak kambing dan domba yang digelar di halaman Kantor Desa Rejosari, mempertandingkan kualitas dan kesehatan hewan ternak.',
                'content' => "Halaman Kantor Desa Rejosari dipenuhi warga yang antusias mengikuti Lomba Ternak Kambing dan Domba. Kegiatan ini diikuti oleh puluhan peternak dari berbagai dusun yang membawa hewan ternak terbaik mereka untuk dinilai oleh tim juri dari perangkat desa.\n\nPenilaian lomba mencakup aspek kesehatan, bobot badan, serta perawatan hewan ternak sehari-hari. Setiap peserta diberi nomor urut sebagai identitas penilaian, dengan tiga besar terbaik memperoleh apresiasi dari Pemerintah Desa Rejosari.\n\nKegiatan ini digagas untuk memacu semangat warga dalam beternak secara mandiri sekaligus menjadi ajang silaturahmi antar peternak di seluruh dusun. Pemerintah Desa berharap kegiatan serupa dapat menjadi agenda rutin tahunan guna mendorong sektor peternakan sebagai salah satu penopang ekonomi keluarga.",
                'image' => '/images/lomba-ternak-kambing.jpg',
                'published_date' => '15 Juni 2026',
                'category' => 'Pertanian',
                'author' => 'Admin Desa',
                'views' => 256,
            ],
            [
                'slug' => 'news-4',
                'title' => 'Verifikasi Lapangan Pembangunan Jalan Aspal Desa Tahun 2025',
                'description' => 'Petugas Pemerintah Desa Rejosari melakukan pengukuran dan verifikasi hasil pengerjaan pembangunan jalan aspal desa sesuai Rencana Anggaran Biaya (RAB) Tahun Anggaran 2025.',
                'content' => "Petugas dari Pemerintah Desa Rejosari melaksanakan verifikasi dan pengukuran lapangan atas hasil pembangunan jalan aspal desa yang telah selesai dikerjakan pada Tahun Anggaran 2025. Kegiatan ini dilakukan untuk memastikan volume dan kualitas pekerjaan sesuai dengan Rencana Anggaran Biaya (RAB) yang telah ditetapkan.\n\nPengukuran dilakukan secara detail pada setiap segmen jalan menggunakan alat ukur manual, didampingi langsung oleh perangkat desa yang membawa dokumen RAB sebagai acuan pembanding di lapangan.\n\nPembangunan jalan aspal ini merupakan salah satu prioritas pembangunan infrastruktur Desa Rejosari untuk meningkatkan konektivitas antar wilayah serta mendukung kelancaran mobilitas dan perekonomian warga.",
                'image' => '/images/pengukuran-jalan-desa.jpg',
                'published_date' => '12 Juni 2026',
                'category' => 'Pembangunan',
                'author' => 'Kasi Pembangunan',
                'views' => 187,
            ],
            [
                'slug' => 'news-5',
                'title' => 'Sarana Air Bersih Sumur Bor dan Tower Air Resmi Diresmikan',
                'description' => 'Pemerintah Desa Rejosari meresmikan pembangunan sumur bor dan tower penampung air bersih guna meningkatkan akses air layak bagi warga di wilayah Kecamatan Belitang Jaya.',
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
                'content' => "Balai Desa Rejosari menjadi tempat berlangsungnya Musyawarah Desa Khusus (Musdesus) dengan agenda sosialisasi dan pembentukan Koperasi Desa Merah Putih. Kegiatan ini dihadiri oleh perangkat desa, Babinsa, Bhabinkamtibmas, tokoh masyarakat, hingga perwakilan warga dari berbagai dusun.\n\nDalam forum tersebut dipaparkan materi mengenai peran koperasi sebagai penggerak perekonomian bangsa serta manfaat yang akan diperoleh warga melalui keanggotaan Koperasi Desa Merah Putih, mulai dari akses permodalan hingga pemasaran hasil pertanian.\n\nKepala Desa Rejosari, Bapak Sriono, menyampaikan bahwa pembentukan koperasi ini diharapkan mampu memperkuat kemandirian ekonomi warga desa. \"Koperasi ini nantinya menjadi wadah bersama untuk kesejahteraan seluruh warga Rejosari,\" ungkapnya di hadapan peserta musyawarah.\n\nMusyawarah ini menjadi langkah awal sebelum proses legalisasi dan penyusunan struktur pengurus Koperasi Desa Merah Putih Rejosari.",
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
                'title' => 'Peninjauan Pembangunan TPT Dusun 01 oleh Forkopimcam',
                'description' => 'Forkopimcam bersama Pemerintah Desa Rejosari meninjau langsung progres pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 01 yang dibiayai penuh melalui Dana Desa (APBN) Tahun Anggaran 2025.',
                'content' => "Forum Koordinasi Pimpinan Kecamatan (Forkopimcam) bersama Pemerintah Desa Rejosari melakukan peninjauan langsung ke lokasi pembangunan Tembok Penahan Tanah (TPT) di wilayah Dusun 01. Proyek dengan volume 7,5 x 0,4 x 3 meter ini menggunakan anggaran Dana Desa (APBN) sebesar Rp 19.716.900 pada Tahun Anggaran 2025.\n\nPeninjauan turut dihadiri oleh unsur TNI, Polri, dan perangkat desa untuk memastikan pekerjaan berjalan sesuai dengan Rencana Anggaran Biaya (RAB) yang telah ditetapkan sebelumnya.\n\nPembangunan TPT ini bertujuan mencegah longsor dan menjaga stabilitas tanah di sekitar jalan desa, sehingga jalur akses warga tetap aman dan tidak mudah rusak akibat pergerakan tanah, khususnya saat musim hujan.",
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

        // Pejabat Desa
        $pejabats = [
            [
                'slug' => 'pejabat-1',
                'name' => 'Bapak Sriono',
                'position' => 'Kepala Desa Rejosari',
                'type' => 'Pimpinan',
                'image' => 'https://randomuser.me/api/portraits/men/72.jpg',
                'contact' => '+62 811-2345-001',
                'email' => 'sriono@rejosari.desa.id',
                'profile' => 'Memimpin penyelenggaraan pemerintahan Desa Rejosari, menetapkan kebijakan strategis pembangunan, serta menjadi penanggung jawab utama pengelolaan Anggaran Pendapatan dan Belanja Desa (APBDes).',
                'sort_order' => 1,
            ],
            [
                'slug' => 'pejabat-2',
                'name' => 'Bapak Sudarno',
                'position' => 'Sekretaris Desa',
                'type' => 'Pimpinan',
                'image' => 'https://randomuser.me/api/portraits/men/65.jpg',
                'contact' => '+62 811-2345-002',
                'email' => 'sudarno@rejosari.desa.id',
                'profile' => 'Bertanggung jawab atas manajemen administrasi dan tata usaha pemerintahan desa, koordinasi antar perangkat desa, serta penyusunan rancangan peraturan dan regulasi desa.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'pejabat-3',
                'name' => 'Bapak Agus Trihartanto',
                'position' => 'Bendahara Desa',
                'type' => 'Kasi / Kaur',
                'image' => 'https://randomuser.me/api/portraits/men/54.jpg',
                'contact' => '+62 811-2345-003',
                'email' => 'agus@rejosari.desa.id',
                'profile' => 'Mengelola pembukuan dan administrasi keuangan desa berbasis Siskeudes secara akuntabel, memastikan penyaluran dana desa tepat guna dan tepat sasaran.',
                'sort_order' => 3,
            ],
            [
                'slug' => 'pejabat-4',
                'name' => 'Bapak Santoso',
                'position' => 'Kepala Urusan Pembangunan (Kaur Pembangunan)',
                'type' => 'Kasi / Kaur',
                'image' => 'https://randomuser.me/api/portraits/men/61.jpg',
                'contact' => '+62 811-2345-004',
                'email' => 'santoso@rejosari.desa.id',
                'profile' => 'Merencanakan, mengawasi, dan mengevaluasi seluruh kegiatan pembangunan infrastruktur fisik desa agar berjalan tepat mutu, tepat waktu, dan tepat anggaran.',
                'sort_order' => 4,
            ],
            [
                'slug' => 'pejabat-5',
                'name' => 'Bapak Lukman',
                'position' => 'Kepala Dusun 1',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/45.jpg',
                'contact' => '+62 811-2345-005',
                'email' => 'lukman@rejosari.desa.id',
                'profile' => 'Mengoordinasikan ketertiban, keamanan siskamling, dan pemutakhiran data kependudukan untuk wilayah Dusun 1.',
                'sort_order' => 5,
            ],
            [
                'slug' => 'pejabat-6',
                'name' => 'Bapak Sukijan',
                'position' => 'Kepala Dusun 2',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/33.jpg',
                'contact' => '+62 811-2345-006',
                'email' => 'sukijan@rejosari.desa.id',
                'profile' => 'Mengoordinasikan kegiatan kemasyarakatan, gotong-royong, dan penyaluran program bantuan desa di wilayah Dusun 2.',
                'sort_order' => 6,
            ],
            [
                'slug' => 'pejabat-7',
                'name' => 'Bapak Suyono',
                'position' => 'Kepala Dusun 3',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/29.jpg',
                'contact' => '+62 811-2345-007',
                'email' => 'suyono@rejosari.desa.id',
                'profile' => 'Memimpin wilayah Dusun 3 dengan fokus pada keamanan lingkungan, mediasi warga, dan pendataan kebutuhan sosial masyarakat.',
                'sort_order' => 7,
            ],
            [
                'slug' => 'pejabat-8',
                'name' => 'Bapak Warjimanto',
                'position' => 'Kepala Dusun 4',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/41.jpg',
                'contact' => '+62 811-2345-008',
                'email' => 'warjimanto@rejosari.desa.id',
                'profile' => 'Mengelola wilayah Dusun 4, koordinasi kegiatan RT/RW, serta penggerak kegiatan musyawarah dan gotong-royong dusun.',
                'sort_order' => 8,
            ],
            [
                'slug' => 'pejabat-9',
                'name' => 'Bapak Sumardi',
                'position' => 'Kepala Dusun 5',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/50.jpg',
                'contact' => '+62 811-2345-009',
                'email' => 'sumardi@rejosari.desa.id',
                'profile' => 'Memimpin Dusun 5 dengan fokus pada pemutakhiran data warga, penyaluran bantuan sosial, dan koordinasi kegiatan lingkungan.',
                'sort_order' => 9,
            ],
            [
                'slug' => 'pejabat-10',
                'name' => 'Bapak M. Soim',
                'position' => 'Kepala Dusun 6',
                'type' => 'Kepala Dusun',
                'image' => 'https://randomuser.me/api/portraits/men/37.jpg',
                'contact' => '+62 811-2345-010',
                'email' => 'soim@rejosari.desa.id',
                'profile' => 'Mengoordinasikan ketertiban, kerukunan warga, dan pendampingan program pemberdayaan masyarakat di wilayah Dusun 6.',
                'sort_order' => 10,
            ],
        ];
        foreach ($pejabats as $item) {
            Pejabat::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Kegiatan Desa
        $kegiatans = [
            [
                'title' => 'Musyawarah Rencana Pembangunan Desa (Musrenbangdes)',
                'date' => '15 Juni 2026',
                'time' => '09:00 - 13:00 WIB',
                'location' => 'Aula Kantor Desa Rejosari',
                'description' => 'Penyusunan Rencana Kerja Pemerintah Desa (RKPDes) anggaran tahun berikutnya dengan menerima usulan langsung dari RT/RW, tokoh masyarakat, dan perwakilan pemuda.',
                'organizer' => 'Badan Permusyawaratan Desa (BPD)',
                'status' => 'Akan Datang',
            ],
            [
                'title' => 'Kerja Bakti Massal & Fogging Pencegahan DBD',
                'date' => '10 Juni 2026',
                'time' => '07:00 - 10:30 WIB',
                'location' => 'Seluruh Wilayah RT/RW Desa Rejosari',
                'description' => 'Membersihkan parit tersumbat, menimbun genangan air, dan melakukan pengasapan (fogging) massal guna mencegah penularan nyamuk Demam Berdarah memasuki musim pancaroba.',
                'organizer' => 'Kader Swadaya & Karang Taruna',
                'status' => 'Akan Datang',
            ],
            [
                'title' => 'Sosialisasi Program Pertanian Cerdas Iklim (Climate-Smart)',
                'date' => '08 Juni 2026',
                'time' => '09:00 - 12:00 WIB',
                'location' => 'Balai Dusun Wanayasa',
                'description' => 'Edukasi cara membaca cuaca ekstrim, penggunaan pupuk organik cair buatan mandiri, dan integrasi penanaman sela (tumpang sari) untuk menjaga kelembaban hara sawah.',
                'organizer' => 'Dinas Pertanian & Gapoktan',
                'status' => 'Sedang Berlangsung',
            ],
            [
                'title' => 'Pekan Imunisasi Nasional (PIN) Balita & Ibu Hamil',
                'date' => '30 Mei 2026',
                'time' => '08:00 - 14:00 WIB',
                'location' => 'Balai Kesehatan Posyandu Dusun Kertamulya',
                'description' => 'Pemberian vaksin folio tetes, vaksin campak rubela, pembagian vitamin A dosis tinggi untuk balita, dan penyuluhan gizi seimbang serta konsumsi zat besi bagi wanita mengandung.',
                'organizer' => 'Kader Posyandu Bougenville',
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
                'description' => 'Masjid Darussalam yang berlokasi di Desa Rejosari, Kecamatan Belitang Jaya, Kabupaten OKU Timur menjadi pusat kegiatan keagamaan warga sekaligus salah satu ikon bangunan bersejarah di lingkungan desa.',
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
                'title' => 'Peringatan HUT Kemerdekaan RI Ke-77',
                'image' => '/images/hut-ri-77-pemdes.jpg',
                'category' => 'Budaya',
                'date' => '03 Juli 2026',
                'description' => 'Seluruh perangkat dan petugas Pemerintah Desa Rejosari berfoto bersama di depan gapura peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-77 yang didirikan di halaman kantor desa.',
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
                'description' => 'Tim Pemerintah Desa bersama Babinsa dan Bhabinkamtibmas memasang label Sertifikasi Ketahanan Pangan Tahun Anggaran 2025 pada kandang ternak warga yang telah memenuhi kriteria kelayakan.',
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

        // Pelapak UMKM
        $pelapak1 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-1'],
            [
                'name' => 'Kelompok Tani Wanayasa Mandiri',
                'phone' => '6281234567890',
                'address' => 'Dusun Wanayasa RT 03/RW 04, Rejosari',
                'avatar' => 'https://tribratanews.respurwakarta.jabar.polri.go.id/wp-content/uploads/2025/08/18-6.jpeg',
            ]
        );
        $pelapak2 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-2'],
            [
                'name' => 'Olahan Ibu Kreatif PKK',
                'phone' => '6287754321000',
                'address' => 'Dusun Kertamulya RT 02/RW 01, Rejosari',
                'avatar' => 'https://pekalongankota.go.id/upload/berita/berita_20211008105708.jpeg',
            ]
        );
        $pelapak3 = Pelapak::updateOrCreate(
            ['slug' => 'pelapak-3'],
            [
                'name' => 'Karya Bambu Lestari (Bapak Yusuf)',
                'phone' => '6281987654321',
                'address' => 'Dusun Mekarsari RT 01/RW 03, Rejosari',
                'avatar' => 'https://assets.pikiran-rakyat.com/crop/0x0:0x0/720x0/webp/photo/2025/11/11/2851784577.jpg',
            ]
        );

        // Produk Lapak Desa
        $products = [
            [
                'slug' => 'prod-1',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Beras Organik Sehat Pandan Wangi',
                'price' => 18500,
                'unit' => 'kg',
                'is_available' => true,
                'description' => 'Beras organik poles premium hasil panen lokal Dusun Wanayasa. Diolah tanpa pengawet, pemutih, mau pun pewangi sintetis. Sangat pulen, harum khas pandan alami, rilis nutrisi lambat, aman dikonsumsi penderita diabetes.',
                'image' => 'https://healthychoice.co.id/cdn/shop/files/Capture00792_1000x1000.jpg?v=1713754629',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-2',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Gula Semut Aren Asli Hutan Desa',
                'price' => 32000,
                'unit' => '500g',
                'is_available' => true,
                'description' => 'Gula aren kristal (gula semut) hasil sadapan nira air nira kelapa/aren alami murni diteduh di punggung kebun Rejosari. Kering sempurna dengan tingkat kelembaban di bawah 2%, larut seketika untuk campuran kopi, teh, bumbu dapur, atau roti.',
                'image' => 'https://arengaindonesia.com/wp-content/uploads/2024/07/arenga-225-gram-dan-1-kg.jpg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-3',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Keripik Pisang Tanduk Karamel Renyah',
                'price' => 12000,
                'unit' => 'pax (150g)',
                'is_available' => true,
                'description' => 'Camilan keripik renyah berbahan pisang tanduk matang pohon pilihan dari kebun setempat. Diiris tipis, digoreng kelapa higienis, dibalut karamel aren tipis merata tanpa bahan pemanis buatan. Dijamin kriuk renyah gurih.',
                'image' => 'https://media.indozone.id/crop/1200x630:0x0/smart/photo/indizone/2022/08/02/o8sAbYl/cara-membuat-keripik-pisang-yang-renyah-dan-tahan-lama-simple53.jpg',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-4',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Kap Lampu Gantung Minimalis Anyaman Bambu',
                'price' => 145000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Kap lampu artistik buatan tangan dari anyaman bambu tali pilihan yang diolah anti jamur dan anti rayap. Mengusung konsep gaya interior Japanese-Scandinavian (Japandi) yang modern, hangat, memendarkan cahaya gemerlap berpola estetis.',
                'image' => 'https://png.pngtree.com/background/20250105/original/pngtree-a-design-bamboo-weave-hanging-lamp-modern-thai-style-picture-image_15479071.jpg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-5',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Besek Bambu Serbaguna Ramah Lingkungan',
                'price' => 3500,
                'unit' => 'pasang',
                'is_available' => true,
                'description' => 'Wadah kotak anyaman bambu berpenutup untuk kemasan makanan hantaran, bumbu, telur, katering nasi, maupun pembungkus daging qurban. Dipilah kokoh halus tanpa duri bambu menyembul kasar.',
                'image' => 'https://cdngnfi2.sgp1.cdn.digitaloceanspaces.com/gnfi/uploads/images/2021/10/0117452021-lintas-mojo.jpg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-6',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Minyak Kelapa Murni (VCO) Homemade',
                'price' => 45000,
                'unit' => 'botol (250ml)',
                'is_available' => false,
                'description' => 'Virgin Coconut Oil kualitas prima hasil perasan kelapa sawit rakyat Rejosari yang diproses dingin tanpa pemanas tinggi maupun pengendapan zat kimiawi beracun. Jernih mengkilap, harum gurih kelapa, sangat bagus sebagai suplemen tubuh, pelembab rambut, atau kulit kering. Kandungan asam laurat tinggi membantu meningkatkan imunitas tubuh secara alami.',
                'image' => 'https://d1vbn70lmn1nqe.cloudfront.net/prod/wp-content/uploads/2023/12/13065415/Ini-Cara-Sederhana-untuk-Membuat-Minyak-Kelapa-Murni-di-Rumah.jpg.webp',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-7',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Benih Padi Organik Varietas Unggul Lokal',
                'price' => 28000,
                'unit' => 'kg',
                'is_available' => true,
                'description' => 'Benih padi bersertifikat label biru hasil seleksi ketat Kelompok Tani Wanayasa Mandiri. Varietas lokal adaptif yang telah teruji tahan terhadap hama wereng dan blast, dengan potensi hasil panen 7-9 ton per hektar di lahan sawah tadah hujan sekalipun. Cocok untuk petani yang ingin beralih ke sistem pertanian organik tanpa risiko gagal panen.',
                'image' => 'https://img.antarafoto.com/cache/1200x799/2023/05/02/panen-raya-padi-program-pemanfaatan-bahan-organik-1596l-dom.jpg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-8',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Rak Buku Minimalis Anyaman Bambu Premium',
                'price' => 385000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Rak buku 3 susun berdesain Japandi-Modern handmade dari bambu apus pilihan berdiameter besar. Melalui proses karbonisasi anti rayap dan pelapisan water-based lacquer ramah lingkungan. Kapasitas tampung hingga 40 buku tebal standar. Berat ringan namun kokoh menopang beban hingga 15 kg. Dimensi: 60x25x90 cm.',
                'image' => 'https://png.pngtree.com/background/20250105/original/pngtree-a-design-bamboo-weave-hanging-lamp-modern-thai-style-picture-image_15479071.jpg',
                'category' => 'Kerajinan',
            ],
            [
                'slug' => 'prod-9',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Tempe Kedelai Organik Segar Harian',
                'price' => 5000,
                'unit' => 'papan (250g)',
                'is_available' => true,
                'description' => 'Tempe segar produksi harian dari kedelai lokal non-GMO pilihan yang difermentasi dengan ragi tradisional. Diproses secara higienis di dapur bersertifikat P-IRT, tekstur padat kompak tidak mudah hancur saat dimasak. Kaya protein nabati, serat, dan probiotik alami yang baik untuk pencernaan keluarga. Tersedia pengiriman pagi hari untuk kesegaran optimal.',
                'image' => 'https://pekalongankota.go.id/upload/berita/berita_20211008105708.jpeg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-10',
                'pelapak_id' => $pelapak1->id,
                'name' => 'Pupuk Kompos Organik Padat Premium',
                'price' => 12000,
                'unit' => 'karung (5kg)',
                'is_available' => true,
                'description' => 'Kompos padat hasil fermentasi 45 hari dari campuran kotoran sapi, jerami padi, dan sisa tanaman sayuran. Dianalisis kandungan N-P-K sesuai standar Kementan, kaya humus dan mikroorganisme pengurai yang menyuburkan tanah secara berkelanjutan. Cocok untuk padi sawah, tanaman sayuran, buah-buahan, dan tanaman hias. Tanpa bau menyengat.',
                'image' => 'https://cdn.antaranews.com/cache/1200x800/2015/07/20150709P_20150705_115700.jpg',
                'category' => 'Pertanian & Sembako',
            ],
            [
                'slug' => 'prod-11',
                'pelapak_id' => $pelapak2->id,
                'name' => 'Kue Apem Jawa Tradisional Kukus',
                'price' => 2500,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Kue apem tradisional berbahan tepung beras lokal, santan kelapa segar, dan gula aren asli yang dikukus dalam cetakan tanah liat khas. Tekstur lembut kenyal dengan aroma pandan alami yang menggugah selera. Tanpa pengawet, pewarna, atau pemanis buatan. Cocok untuk acara hajatan, selamatan, atau oleh-oleh khas desa. Minimum pemesanan 20 pcs.',
                'image' => 'https://healthychoice.co.id/cdn/shop/files/Capture00792_1000x1000.jpg?v=1713754629',
                'category' => 'Olahan Makanan',
            ],
            [
                'slug' => 'prod-12',
                'pelapak_id' => $pelapak3->id,
                'name' => 'Nampan Anyaman Bambu Dekoratif',
                'price' => 55000,
                'unit' => 'pcs',
                'is_available' => true,
                'description' => 'Nampan saji bulat diameter 35 cm anyaman bambu pola tradisional dengan finishing natural oil. Multifungsi sebagai nampan makan, alas pajangan buah, dekorasi dinding, atau alas pot tanaman. Setiap produk memiliki motif anyaman unik karena dibuat sepenuhnya dengan tangan oleh pengrajin berpengalaman Dusun Mekarsari. Dilengkapi tali gantung premium.',
                'image' => 'https://cdngnfi2.sgp1.cdn.digitaloceanspaces.com/gnfi/uploads/images/2021/10/0117452021-lintas-mojo.jpg',
                'category' => 'Kerajinan',
            ],
        ];
        foreach ($products as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Saran & Aspirasi Warga
        $sarans = [
            [
                'name' => 'Warga Desa',
                'email' => 'rudi@gmail.com',
                'category' => 'Saran',
                'message' => 'Mohon diadakan pelatihan pemasaran digital lanjutan untuk produk anyaman bambu kami agar kelak bisa bersaing di pasaran lebih luas lagi. Terima kasih pemdes!',
                'status' => 'Diterima',
                'submitted_date' => '07 Juni 2026',
            ],
            [
                'name' => 'Warga Desa',
                'email' => 'dewi.l@gmail.com',
                'category' => 'Aspirasi',
                'message' => 'Sangat mengapresiasi keaktifan ibu-ibu kader bidan yang mendampingi gizi tumbuh kembang balita kami di Dusun Kertamulya hingga tuntas bebas stunting.',
                'status' => 'Diterima',
                'submitted_date' => '04 Juni 2026',
            ],
        ];
        foreach ($sarans as $item) {
            SaranMasukan::updateOrCreate(
                ['email' => $item['email'], 'message' => $item['message']],
                $item
            );
        }

        // Monografi Desa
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
                        ['name' => 'Dusun Rejosari', 'populasi' => 1510, 'kk' => 380],
                        ['name' => 'Dusun Kertamulya', 'populasi' => 1240, 'kk' => 322],
                        ['name' => 'Dusun Mekarsari', 'populasi' => 1024, 'kk' => 268],
                        ['name' => 'Dusun Wanayasa', 'populasi' => 1050, 'kk' => 278],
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
                        ['role' => 'Dokter Umum S1', 'count' => 2, 'status' => 'Aktif di Pustu'],
                        ['role' => 'Bidan Desa Terdaftar', 'count' => 4, 'status' => 'Siap Siaga 24 Jam'],
                        ['role' => 'Perawat Ahli Madya', 'count' => 6, 'status' => 'Layanan Homecare'],
                        ['role' => 'Kader Posyandu Terlatih', 'count' => 24, 'status' => 'Sukarelawan Aktif'],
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
                        ['type' => 'Sawah Pertanian', 'size' => '215 Ha'],
                        ['type' => 'Pemukiman/Rumah', 'size' => '108 Ha'],
                        ['type' => 'Kebun Campuran', 'size' => '55 Ha'],
                        ['type' => 'Fasilitas Umum & Jalan', 'size' => '34,5 Ha'],
                    ],
                    'schools' => [
                        ['name' => 'PAUD Melati & TK Kartika', 'type' => 'Pendidikan Anak Usia Dini', 'qty' => 3],
                        ['name' => 'SD Negeri Rejosari 1 & 2', 'type' => 'Sekolah Dasar', 'qty' => 2],
                        ['name' => 'Madrasah Ibtidaiyah Wanayasa', 'type' => 'Pendidikan Dasar Islam', 'qty' => 1],
                        ['name' => 'SMP Negeri Kertarahayu 2', 'type' => 'Sekolah Menengah Pertama', 'qty' => 1],
                        ['name' => 'Pondok Pesantren Al-Hidayah', 'type' => 'Pariwisata & Religi', 'qty' => 1],
                    ],
                    'healthFacilities' => [
                        ['name' => 'Puskesmas Pembantu (Pustu) Rejosari', 'type' => 'Layanan Primer', 'qty' => 1],
                        ['name' => 'Pos Kesehatan Desa (Poskesdes)', 'type' => 'Layanan Darurat', 'qty' => 1],
                        ['name' => 'Balai Kesehatan Posyandu Dusun', 'type' => 'Kesehatan Ibu & Anak', 'qty' => 4],
                        ['name' => 'Apotek Mandiri Desa', 'type' => 'Penyedia Obat', 'qty' => 1],
                    ],
                    'publicFacilities' => [
                        ['name' => 'Kantor Kepala Desa & Aula Utama', 'category' => 'Administrasi', 'desc' => 'Pelayanan prima berpendingin AC, ramah disabilitas'],
                        ['name' => 'Balai Dusun Bersama', 'category' => 'Kemasyarakatan', 'desc' => 'Tersedia di 4 Dusun untuk sarana rembuk warga dan adat'],
                        ['name' => 'Lapangan Sepak Bola & Gelanggang Voli', 'category' => 'Olahraga', 'desc' => 'Fasilitas olahraga warga terbuka lengkap dengan lampu malam'],
                        ['name' => 'Masjid Jame Al-Barokah + 8 Mushola', 'category' => 'Peribadatan', 'desc' => 'Tersebar proporsional menunjang kerukunan spiritual penduduk'],
                        ['name' => 'Gereja Kristen Protestan Kasih', 'category' => 'Peribadatan', 'desc' => 'Fasilitas ibadah umat Kristiani di Dusun Kertamulya'],
                        ['name' => 'Jalan Desa Serta Penghubung Dusun', 'category' => 'Infrastruktur', 'desc' => '8,5 km jalan rabat beton berpori + 4,2 km jalan aspal halus'],
                    ],
                ],
            ]
        );
    }
}
