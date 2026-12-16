<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_users_without_password(): void
    {
        $admin = User::factory()->create([
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'nama' => 'Budi Petugas',
            'email' => 'budi@example.com',
            'role' => Role::Petugas,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->getJson('/api/users');

        $response->assertStatus(200)
            ->assertJsonFragment(['email' => $petugas->email])
            ->assertJsonMissingPath('data.0.password');
    }

    public function test_admin_can_create_user_and_new_user_can_login(): void
    {
        $admin = User::factory()->create([
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $createResponse = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/users', [
                'nama' => 'Siti Petugas',
                'email' => 'siti@example.com',
                'password' => 'password123',
                'role' => Role::Petugas->value,
            ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.email', 'siti@example.com')
            ->assertJsonMissingPath('data.password');

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'siti@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
    }

    public function test_create_user_fails_with_duplicate_email_or_short_password(): void
    {
        $admin = User::factory()->create([
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        User::factory()->create([
            'email' => 'ada@example.com',
            'role' => Role::Petugas,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/users', [
                'nama' => 'User Duplikat',
                'email' => 'ada@example.com',
                'password' => 'password123',
                'role' => Role::Petugas->value,
            ])
            ->assertStatus(422);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/users', [
                'nama' => 'Password Pendek',
                'email' => 'pendek@example.com',
                'password' => '1234567',
                'role' => Role::Petugas->value,
            ])
            ->assertStatus(422);
    }

    public function test_admin_can_deactivate_other_user_and_inactive_user_cannot_login(): void
    {
        $admin = User::factory()->create([
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $petugas = User::factory()->create([
            'email' => 'nonaktif@example.com',
            'password' => 'password123',
            'role' => Role::Petugas,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/users/{$petugas->id}/status", [
                'is_active' => false,
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.is_active', false);

        $this->postJson('/api/auth/login', [
            'email' => 'nonaktif@example.com',
            'password' => 'password123',
        ])
            ->assertStatus(403)
            ->assertJsonFragment(['code' => 'ACCOUNT_INACTIVE']);
    }

    public function test_admin_cannot_deactivate_own_account(): void
    {
        $admin = User::factory()->create([
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->patchJson("/api/users/{$admin->id}/status", [
                'is_active' => false,
            ])
            ->assertStatus(409)
            ->assertJsonFragment(['code' => 'CANNOT_DEACTIVATE_SELF']);
    }

    public function test_petugas_cannot_access_users_endpoints(): void
    {
        $petugas = User::factory()->create([
            'role' => Role::Petugas,
            'is_active' => true,
        ]);

        $target = User::factory()->create([
            'role' => Role::Petugas,
            'is_active' => true,
        ]);

        $this->actingAs($petugas, 'sanctum')->getJson('/api/users')->assertStatus(403);
        $this->actingAs($petugas, 'sanctum')->postJson('/api/users', [])->assertStatus(403);
        $this->actingAs($petugas, 'sanctum')
            ->patchJson("/api/users/{$target->id}/status", ['is_active' => false])
            ->assertStatus(403);
    }
}
