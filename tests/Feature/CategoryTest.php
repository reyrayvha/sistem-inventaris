<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => Role::Admin->value,
            'is_active' => true,
        ]);
    }

    private function makePetugas(): User
    {
        return User::factory()->create([
            'role' => Role::Petugas->value,
            'is_active' => true,
        ]);
    }

    public function test_authenticated_user_can_list_categories(): void
    {
        $user = $this->makePetugas();
        Category::create([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Perangkat elektronik',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/categories');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'nama_kategori' => 'Elektronik',
                'deskripsi' => 'Perangkat elektronik',
            ]);
    }

    public function test_admin_can_create_update_and_delete_unused_category(): void
    {
        $admin = $this->makeAdmin();

        $createResponse = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/categories', [
                'nama_kategori' => 'ATK',
                'deskripsi' => 'Alat tulis kantor',
            ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.nama_kategori', 'ATK');

        $categoryId = $createResponse->json('data.id');

        $updateResponse = $this->actingAs($admin, 'sanctum')
            ->putJson("/api/categories/{$categoryId}", [
                'nama_kategori' => 'ATK Kantor',
                'deskripsi' => 'Diperbarui',
            ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.nama_kategori', 'ATK Kantor');

        $deleteResponse = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/categories/{$categoryId}");

        $deleteResponse->assertStatus(204);
    }

    public function test_petugas_cannot_create_update_or_delete_category(): void
    {
        $petugas = $this->makePetugas();
        $category = Category::create([
            'nama_kategori' => 'Furnitur',
            'deskripsi' => 'Meja dan kursi',
        ]);

        $this->actingAs($petugas, 'sanctum')
            ->postJson('/api/categories', ['nama_kategori' => 'Baru'])
            ->assertStatus(403);

        $this->actingAs($petugas, 'sanctum')
            ->putJson("/api/categories/{$category->id}", ['nama_kategori' => 'Ubah'])
            ->assertStatus(403);

        $this->actingAs($petugas, 'sanctum')
            ->deleteJson("/api/categories/{$category->id}")
            ->assertStatus(403);
    }

    public function test_store_category_returns_422_when_name_missing_or_duplicate(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/categories', [])
            ->assertStatus(422);

        Category::create(['nama_kategori' => 'Elektronik']);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/categories', ['nama_kategori' => 'Elektronik'])
            ->assertStatus(422);
    }

    public function test_deleting_category_in_use_returns_409_resource_in_use(): void
    {
        $admin = $this->makeAdmin();
        $category = Category::create(['nama_kategori' => 'Elektronik']);

     Item::create([
    'category_id' => $category->id,
    'kode_barang' => 'BRG-001',
    'nama_barang' => 'Laptop',
    'satuan' => 'unit',
    'stok_saat_ini' => 5,
]);

        $response = $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(409)
            ->assertJsonPath('error.code', 'RESOURCE_IN_USE');
    }
}