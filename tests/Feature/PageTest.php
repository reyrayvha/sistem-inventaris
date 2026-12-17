<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Memeriksa halaman web: siapa boleh membuka apa, dan bagian Admin tidak tampil untuk Petugas.
class PageTest extends TestCase
{
    use RefreshDatabase;

    private const HALAMAN = [
        '/dashboard', '/items', '/suppliers', '/transactions/stock-in', '/transactions/stock-out',
        '/stock', '/histories', '/reports',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_belum_login_diarahkan_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');

        foreach ([...self::HALAMAN, '/users'] as $alamat) {
            $this->get($alamat)->assertRedirect('/login');
        }
    }

    public function test_halaman_login_tidak_menampilkan_akun_contoh(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('form-login')
            ->assertDontSee('password123')
            ->assertDontSee('admin@inventaris.id');
    }

    public function test_yang_sudah_login_tidak_perlu_login_lagi(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/dashboard');
    }

    public function test_admin_bisa_membuka_semua_halaman(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ([...self::HALAMAN, '/users'] as $alamat) {
            $this->get($alamat)->assertOk()->assertSee('Pengelola User');
        }

        $this->get('/items')->assertSee('form-kategori')->assertSee('form-barang');
        $this->get('/suppliers')->assertSee('form-supplier');
    }

    public function test_petugas_hanya_melihat_data_master(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (self::HALAMAN as $alamat) {
            $this->get($alamat)->assertOk()->assertDontSee('Pengelola User');
        }

        $this->get('/items')->assertDontSee('form-kategori')->assertDontSee('form-barang')->assertDontSee('Aksi');
        $this->get('/suppliers')->assertDontSee('form-supplier')->assertDontSee('Aksi');
        $this->get('/users')->assertForbidden();
    }

    public function test_akun_nonaktif_dikeluarkan_ke_halaman_login(): void
    {
        $this->actingAs(User::factory()->nonaktif()->create())->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest('web');
    }

    public function test_https_dari_proxy_dikenali(): void
    {
        // Nginx di VPS meneruskan request lewat jaringan internal Docker.
        $this->withServerVariables(['REMOTE_ADDR' => '172.18.0.1'])
            ->get('/', ['X-Forwarded-Proto' => 'https'])
            ->assertRedirect('https://localhost:8080/dashboard');
    }
}
