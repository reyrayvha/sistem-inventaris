<?php

namespace Tests\Feature;

use App\Exceptions\ApiErrorRenderer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use RuntimeException;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_pesan_validasi_berbahasa_indonesia(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->postJson('/api/suppliers', [])
            ->assertStatus(422)
            ->assertJsonPath('error.fields.nama_supplier.0', 'Nama supplier wajib diisi.');
    }

    public function test_error_server_tidak_membocorkan_detail(): void
    {
        config(['app.debug' => false]);

        $response = (new ApiErrorRenderer)(
            new RuntimeException('SQLSTATE rahasia: password=xyz'),
            Request::create('/api/items'),
        );

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame('SERVER_ERROR', $response->getData(true)['error']['code']);
        $this->assertStringNotContainsString('rahasia', $response->getContent());
    }

    public function test_semua_endpoint_api_punya_batas_request(): void
    {
        $this->actingAs(User::factory()->create())
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertHeader('X-RateLimit-Limit', 120);
    }

    public function test_seeder_menolak_produksi_tanpa_seed_password(): void
    {
        $this->app['env'] = 'production';
        config(['app.seed_password' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('SEED_PASSWORD wajib diisi di produksi.');

        // Dipanggil langsung, karena db:seed di produksi meminta konfirmasi dulu.
        $this->app->make(DatabaseSeeder::class)->run();
    }

    public function test_seeder_memakai_seed_password(): void
    {
        config(['app.seed_password' => 'RahasiaKuat#2026']);
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/api/auth/login', ['email' => 'admin@inventaris.id', 'password' => 'RahasiaKuat#2026'])
            ->assertOk();
        $this->postJson('/api/auth/login', ['email' => 'admin@inventaris.id', 'password' => 'password123'])
            ->assertStatus(422);
    }
}
