<?php

namespace Tests\Feature;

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

    public function test_public_portal_pages_render_successfully(): void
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
            '/tentang',
            '/tentang/profil-sejarah',
            '/tentang/pemerintahan',
            '/tentang/kegiatan',
            '/tentang/galeri',
            '/tentang/saran',
            '/tentang/pejabat/pejabat-1',
            '/tentang/galeri/gal-1',
            '/lapak',
            '/lapak/produk/prod-1',
            '/lapak/pelapak/pelapak-1',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_public_forms_persist_to_database(): void
    {
        $saranRes = $this->post('/saran', [
            'name' => 'Ahmad Warga',
            'email' => 'ahmad@example.com',
            'category' => 'Aspirasi',
            'message' => 'Mohon perbaikan lampu jalan di Dusun 2.',
        ]);
        $saranRes->assertRedirect('/tentang/saran');
        $this->assertDatabaseHas('saran_masukans', ['email' => 'ahmad@example.com']);

        $newsRes = $this->post('/newsletter', [
            'email' => 'warga@example.com',
        ]);
        $newsRes->assertRedirect();
        $this->assertDatabaseHas('newsletters', ['email' => 'warga@example.com']);
    }

    public function test_rest_api_endpoints_work(): void
    {
        foreach ([
            '/api/v1/banners',
            '/api/v1/berita',
            '/api/v1/berita/news-1',
            '/api/v1/monografi',
            '/api/v1/pejabat',
            '/api/v1/kegiatan',
            '/api/v1/galeri',
            '/api/v1/pelapak',
            '/api/v1/produk',
            '/api/v1/saran',
        ] as $endpoint) {
            $this->getJson($endpoint)->assertStatus(200)->assertJsonStructure(['data']);
        }

        $this->postJson('/api/v1/saran', [
            'email' => 'api@example.com',
            'category' => 'Saran',
            'message' => 'Test aspirasi melalui REST API.',
        ])->assertStatus(201);

        $this->postJson('/api/v1/newsletter', [
            'email' => 'api-sub@example.com',
        ])->assertStatus(201);
    }

    public function test_admin_auth_and_backend_pages_work(): void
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

        // Verify login using username "admin" and password "password123"
        $this->post('/admin/login', [
            'login' => 'admin',
            'password' => 'password123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        // Verify login using email "admin@rejosari.desa.id" and password "password123"
        $this->post('/admin/login', [
            'login' => 'admin@rejosari.desa.id',
            'password' => 'password123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();

        $admin = User::where('username', 'admin')->firstOrFail();

        foreach ([
            '/admin',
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
        ] as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        // Verify CRUD create Berita via admin
        $this->actingAs($admin)->post('/admin/berita', [
            'title' => 'Rapat Musyawarah Desa 2026',
            'category' => 'Pemerintahan',
            'author' => 'Admin Desa',
            'published_date' => '01 Juli 2026',
            'description' => 'Ringkasan rapat musyawarah desa.',
            'content' => 'Isi lengkap berita rapat musyawarah desa Rejosari.',
        ])->assertRedirect('/admin/berita');

        $this->assertDatabaseHas('beritas', ['title' => 'Rapat Musyawarah Desa 2026']);
    }
}
