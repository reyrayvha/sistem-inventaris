<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Meniru request dari browser aplikasi sendiri, agar Sanctum memakai session.
        $this->withHeader('Referer', 'http://localhost');

        // Route percobaan khusus tes untuk memeriksa pembatasan Admin.
        Route::middleware(['api', 'auth:sanctum', 'aktif', 'admin'])
            ->get('/api/uji-admin', fn () => ['data' => true]);
    }

    private function login(User $user, string $password = 'password')
    {
        return $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => $password]);
    }

    public function test_login_berhasil_tanpa_membocorkan_password(): void
    {
        $user = User::factory()->create();

        $this->login($user)
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role', 'PETUGAS')
            ->assertJsonMissingPath('data.password');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_password_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->login($user, 'salah')->assertStatus(422)->assertJsonPath('error.code', 'INVALID_CREDENTIALS');
        $this->assertGuest('web');
    }

    public function test_input_kosong_menghasilkan_error_validasi(): void
    {
        $this->postJson('/api/auth/login', [])
            ->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonStructure(['error' => ['fields' => ['email', 'password']]]);
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = User::factory()->nonaktif()->create();

        $this->login($user)->assertForbidden()->assertJsonPath('error.code', 'ACCOUNT_INACTIVE');
        $this->assertGuest('web');
    }

    public function test_percobaan_login_dibatasi(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->login($user, 'salah')->assertStatus(422);
        }

        $this->login($user)->assertStatus(429)->assertJsonPath('error.code', 'TOO_MANY_REQUESTS');
    }

    public function test_belum_login_ditolak(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized()->assertJsonPath('error.code', 'UNAUTHENTICATED');
    }

    public function test_akun_yang_dinonaktifkan_langsung_kehilangan_akses(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/auth/me')->assertOk();

        $user->update(['is_active' => false]);

        $this->actingAs($user)->getJson('/api/auth/me')
            ->assertForbidden()
            ->assertJsonPath('error.code', 'ACCOUNT_INACTIVE');
    }

    public function test_petugas_ditolak_di_halaman_admin(): void
    {
        $this->actingAs(User::factory()->create())->getJson('/api/uji-admin')
            ->assertForbidden()
            ->assertJsonPath('error.code', 'FORBIDDEN');
    }

    public function test_admin_diizinkan(): void
    {
        $this->actingAs(User::factory()->admin()->create())->getJson('/api/uji-admin')->assertOk();
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();
        $this->login($user)->assertOk();

        $this->postJson('/api/auth/logout')->assertNoContent();

        $this->assertGuest('web');
    }
}
