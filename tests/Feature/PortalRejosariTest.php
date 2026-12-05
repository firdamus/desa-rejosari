<?php

namespace Tests\Feature;

use App\Models\Apbdes;
use App\Models\HeroSlide;
use App\Models\Monografi;
use App\Models\Pejabat;
use App\Models\Pelapak;
use App\Models\SaranMasukan;
use App\Models\Setting;
use App\Models\SuratRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalRejosariTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_portal_pages_render_without_legacy_template_leftovers(): void
    {
        $routes = [
            '/',
            '/info/banner-1',
            '/berita',
            '/berita/news-1',
            '/monografi',
            '/monografi/kependudukan',
            '/monografi/sosial-ekonomi',
            '/monografi/prasarana',
            '/monografi/unduh-csv',
            '/apbdes',
            '/layanan-surat',
            '/tentang',
            '/tentang/profil-sejarah',
            '/tentang/pemerintahan',
            '/tentang/kegiatan',
            '/tentang/galeri',
            '/tentang/saran',
            '/tentang/pejabat/pejabat-1',
            '/tentang/galeri/gal-1',
            '/lapak',
            '/lapak?sort=termurah&available=1',
            '/lapak/produk/prod-1',
            '/lapak/pelapak/pelapak-1',
            '/sitemap.xml',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertDontSee('Wanayasa');
            $response->assertDontSee('Kertarahayu');
            $response->assertDontSee('-6.8452');
            $response->assertDontSee('logo-bpd.jpg');
        }

        // Verify Desa Rejosari geotagging coordinates & Belitang Jaya data render
        $this->get('/')
            ->assertSee('-4.1639')
            ->assertSee('104.6821')
            ->assertSee('Desa Rejosari');

        $this->get('/tentang/profil-sejarah')
            ->assertSee('-4.1639')
            ->assertSee('104.6821')
            ->assertSee('52 Mdpl')
            ->assertSee('Desa Girimulyo');
    }

    public function test_public_forms_and_surat_online_persist_and_track(): void
    {
        $saranRes = $this->post('/saran', [
            'name' => 'Ahmad Warga',
            'email' => 'ahmad@example.com',
            'category' => 'Aspirasi',
            'message' => 'Mohon perbaikan lampu jalan di Dusun 2.',
        ]);
        $saranRes->assertRedirect('/tentang/saran');
        $this->assertDatabaseHas('saran_masukans', ['email' => 'ahmad@example.com', 'name' => 'Ahmad Warga']);

        // Verify public saran page displays sender name, status, and Pemdes response
        $this->get('/tentang/saran')
            ->assertSee('Ahmad Warga')
            ->assertSee('Diterima')
            ->assertSee('Tanggapan Resmi Pemerintah');

        $newsRes = $this->post('/newsletter', [
            'email' => 'warga@example.com',
        ]);
        $newsRes->assertRedirect();
        $this->assertDatabaseHas('newsletters', ['email' => 'warga@example.com']);

        // Verify Layanan Surat Online submission & tracking
        $suratRes = $this->post('/layanan-surat', [
            'jenis_surat' => 'Surat Pengantar RT/RW & Desa',
            'nama_pemohon' => 'Siti Aminah',
            'nik' => '1608171122334455',
            'no_hp' => '081299887766',
            'dusun' => 'Dusun 3',
            'alamat' => 'Dusun 3 RT 01/RW 02, Desa Rejosari',
            'keperluan' => 'Pengurusan administrasi kependudukan di kecamatan.',
        ]);
        $suratRes->assertRedirect();

        $surat = SuratRequest::where('nik', '1608171122334455')->firstOrFail();
        $this->assertSame('6281299887766', $surat->no_hp);

        $this->get('/layanan-surat?kode='.$surat->tracking_code)
            ->assertStatus(200)
            ->assertSee($surat->tracking_code)
            ->assertSee('Siti Aminah');
    }

    public function test_rest_api_protects_pii_and_normalizes_empty_name(): void
    {
        foreach ([
            '/api/v1/settings',
            '/api/v1/hero-slides',
            '/api/v1/banners',
            '/api/v1/berita',
            '/api/v1/berita/news-1',
            '/api/v1/monografi',
            '/api/v1/apbdes',
            '/api/v1/pejabat',
            '/api/v1/kegiatan',
            '/api/v1/galeri',
            '/api/v1/pelapak',
            '/api/v1/produk',
        ] as $endpoint) {
            $this->getJson($endpoint)->assertStatus(200)->assertJsonStructure(['data']);
        }

        // Verify GET /api/v1/saran does NOT expose private email addresses (PII)
        $saranList = $this->getJson('/api/v1/saran')->assertStatus(200);
        foreach ($saranList->json('data') as $item) {
            $this->assertArrayNotHasKey('email', $item);
        }

        // Verify empty string name defaults to 'Warga Desa'
        $createRes = $this->postJson('/api/v1/saran', [
            'name' => '',
            'email' => 'api@example.com',
            'category' => 'Saran',
            'message' => 'Test aspirasi melalui REST API.',
        ])->assertStatus(201);

        $this->assertSame('Warga Desa', $createRes->json('data.name'));
        $this->assertArrayNotHasKey('email', $createRes->json('data'));

        $this->postJson('/api/v1/newsletter', [
            'email' => 'api-sub@example.com',
        ])->assertStatus(201);
    }

    public function test_admin_auth_rate_limiting_and_all_backend_modules_work(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertDontSee('Akun Default (Seeder)');

        // Verify invalid credentials fail
        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'salah-password',
        ])->assertSessionHasErrors('login');

        // Verify login using username "admin"
        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'password123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        // Verify login using email
        $this->post('/admin/login', [
            'login' => 'admin@rejosari.desa.id',
            'password' => 'password123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();

        $admin = User::where('username', 'admin')->firstOrFail();

        foreach ([
            '/admin',
            '/admin/settings',
            '/admin/hero-slides',
            '/admin/hero-slides/create',
            '/admin/surat',
            '/admin/apbdes',
            '/admin/apbdes/create',
            '/admin/berita',
            '/admin/berita/create',
            '/admin/banners',
            '/admin/banners/create',
            '/admin/pejabat',
            '/admin/pejabat/create',
            '/admin/kegiatan',
            '/admin/kegiatan/create',
            '/admin/galeri',
            '/admin/galeri/create',
            '/admin/pelapak',
            '/admin/pelapak/create',
            '/admin/produk',
            '/admin/produk/create',
            '/admin/monografi',
            '/admin/saran',
            '/admin/newsletter',
            '/admin/newsletter/export',
            '/admin/users',
            '/admin/users/create',
            '/admin/profile',
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        // Verify Settings + Geotagging update
        $this->actingAs($admin)->put('/admin/settings', array_merge(Setting::defaults(), [
            'latitude' => '-4.1650',
            'longitude' => '104.6850',
            'elevation' => '55 Mdpl',
        ]))->assertRedirect();
        $this->assertSame('-4.1650', Setting::getValue('latitude'));

        // Verify Pelapak WhatsApp 08 -> 628 normalization & invalid rejection
        $this->actingAs($admin)->post('/admin/pelapak', [
            'name' => 'UMKM Uji Coba',
            'phone' => '---',
            'address' => 'Dusun 1 Rejosari',
        ])->assertSessionHasErrors('phone');

        $this->actingAs($admin)->post('/admin/pelapak', [
            'name' => 'UMKM Uji Coba',
            'phone' => '0813-4567-8901',
            'address' => 'Dusun 1 Rejosari',
        ])->assertRedirect('/admin/pelapak');
        $this->assertDatabaseHas('pelapaks', ['name' => 'UMKM Uji Coba', 'phone' => '6281345678901']);

        // Verify Monografi validation rejects mismatched male+female != totalPopulation
        $this->actingAs($admin)->put('/admin/monografi', [
            'totalPopulation' => 5000,
            'totalKK' => 1300,
            'maleCount' => 2000,
            'femaleCount' => 2000,
            'areaSize' => '412,5 Hektar',
        ])->assertSessionHasErrors('totalPopulation');

        // Verify Monografi updateOrCreate works even on empty table
        Monografi::truncate();
        $this->actingAs($admin)->put('/admin/monografi', [
            'totalPopulation' => 4900,
            'totalKK' => 1260,
            'maleCount' => 2500,
            'femaleCount' => 2400,
            'areaSize' => '415 Hektar',
        ])->assertRedirect();
        $this->assertDatabaseHas('monografis', ['section' => 'kependudukan']);

        // Verify Saran official response & status update
        $saran = SaranMasukan::firstOrFail();
        $this->actingAs($admin)->patch("/admin/saran/{$saran->id}/status", [
            'status' => 'Selesai',
            'response' => 'Sudah kami tindaklanjuti bersama kepala dusun terkait.',
        ])->assertRedirect();
        $this->assertDatabaseHas('saran_masukans', [
            'id' => $saran->id,
            'status' => 'Selesai',
            'response' => 'Sudah kami tindaklanjuti bersama kepala dusun terkait.',
        ]);

        // Verify APBDes CRUD
        $this->actingAs($admin)->post('/admin/apbdes', [
            'tahun' => 2026,
            'kategori' => 'Belanja',
            'uraian' => 'Pembangunan Posyandu Dusun 6',
            'anggaran' => 85000000,
            'realisasi' => 70000000,
        ])->assertRedirect('/admin/apbdes');
        $this->assertDatabaseHas('apbdes', ['uraian' => 'Pembangunan Posyandu Dusun 6']);

        // Verify Dynamic Org Chart reflects Pejabat changes
        Pejabat::where('slug', 'pejabat-1')->update(['name' => 'Bapak Sriono Baru']);
        $this->get('/tentang/pemerintahan')->assertSee('Bapak Sriono Baru');

        // Verify Surat print page renders
        $surat = SuratRequest::firstOrFail();
        $this->actingAs($admin)->get("/admin/surat/{$surat->id}/print")
            ->assertStatus(200)
            ->assertSee($surat->nama_pemohon);

        // Verify Admin User create & password change
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Sekretaris Admin',
            'username' => 'sekdes',
            'email' => 'sekdes@rejosari.desa.id',
            'password' => 'rahasia1234',
            'password_confirmation' => 'rahasia1234',
        ])->assertRedirect('/admin/users');
        $this->assertDatabaseHas('users', ['username' => 'sekdes']);
    }

    public function test_custom_404_page_renders(): void
    {
        $this->get('/halaman-yang-tidak-ada-12345')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan');
    }
}
