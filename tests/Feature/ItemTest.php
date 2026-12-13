<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'ADMIN'): User
    {
        return User::factory()->create([
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_logged_in_user_can_list_filter_and_view_item_detail(): void
    {
        $petugas = $this->makeUser('PETUGAS');
        $elektronik = Category::create(['nama_kategori' => 'Elektronik']);
        $atk = Category::create(['nama_kategori' => 'ATK']);

        // stok_saat_ini (0) <= stok_minimum (5) => MINIMUM
        $itemMin = Item::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Mouse Wireless',
            'category_id' => $elektronik->id,
            'satuan' => 'pcs',
            'stok_minimum' => 5,
        ]);

        // stok_saat_ini (10) > stok_minimum (3) => AMAN
        $itemAman = Item::create([
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Kertas A4',
            'category_id' => $atk->id,
            'satuan' => 'rim',
            'stok_minimum' => 3,
        ]);
        $itemAman->stok_saat_ini = 10;
        $itemAman->save();

        // Filter search & status
        $this->actingAs($petugas)
            ->getJson('/api/items?search=Mouse&status=MINIMUM')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kode_barang', 'BRG-001')
            ->assertJsonPath('data.0.status', 'MINIMUM');

        // Filter category_id & status AMAN
        $this->actingAs($petugas)
            ->getJson("/api/items?category_id={$atk->id}&status=AMAN")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.kode_barang', 'BRG-002')
            ->assertJsonPath('data.0.status', 'AMAN');

        // Detail item
        $this->actingAs($petugas)
            ->getJson("/api/items/{$itemMin->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $itemMin->id)
            ->assertJsonPath('data.category.nama_kategori', 'Elektronik');
    }

    public function test_admin_can_create_and_update_item_without_changing_stock(): void
    {
        $admin = $this->makeUser('ADMIN');
        $category = Category::create(['nama_kategori' => 'Elektronik']);

        // Create (stok_saat_ini harus tetap 0 walau dikirim di payload)
        $createRes = $this->actingAs($admin)
            ->postJson('/api/items', [
                'kode_barang' => 'BRG-010',
                'nama_barang' => 'Keyboard Mechanical',
                'category_id' => $category->id,
                'satuan' => 'pcs',
                'stok_minimum' => 2,
                'stok_saat_ini' => 999,
            ])
            ->assertCreated()
            ->assertJsonPath('data.stok_saat_ini', 0)
            ->assertJsonPath('data.status', 'MINIMUM');

        $itemId = $createRes->json('data.id');

        // Update (stok_saat_ini tidak ikut berubah)
        $this->actingAs($admin)
            ->putJson("/api/items/{$itemId}", [
                'kode_barang' => 'BRG-010',
                'nama_barang' => 'Keyboard Mechanical RGB',
                'category_id' => $category->id,
                'satuan' => 'unit',
                'stok_minimum' => 4,
                'stok_saat_ini' => 500,
            ])
            ->assertOk()
            ->assertJsonPath('data.nama_barang', 'Keyboard Mechanical RGB')
            ->assertJsonPath('data.stok_saat_ini', 0);
    }

    public function test_validation_error_returns_422(): void
    {
        $admin = $this->makeUser('ADMIN');

        $this->actingAs($admin)
            ->postJson('/api/items', [
                'kode_barang' => '',
                'nama_barang' => '',
                'category_id' => 9999,
                'satuan' => '',
                'stok_minimum' => -1,
            ])
            ->assertStatus(422)
            ->assertJsonPath('error.code', 'VALIDATION_ERROR');
    }

    public function test_petugas_forbidden_to_create_update_or_delete_item(): void
    {
        $petugas = $this->makeUser('PETUGAS');
        $category = Category::create(['nama_kategori' => 'Elektronik']);
        $item = Item::create([
            'kode_barang' => 'BRG-020',
            'nama_barang' => 'Monitor',
            'category_id' => $category->id,
            'satuan' => 'unit',
            'stok_minimum' => 1,
        ]);

        $this->actingAs($petugas)
            ->postJson('/api/items', [
                'kode_barang' => 'BRG-021',
                'nama_barang' => 'Webcam',
                'category_id' => $category->id,
                'satuan' => 'unit',
                'stok_minimum' => 1,
            ])
            ->assertStatus(403);

        $this->actingAs($petugas)
            ->putJson("/api/items/{$item->id}", [
                'kode_barang' => 'BRG-020',
                'nama_barang' => 'Monitor 24 Inch',
                'category_id' => $category->id,
                'satuan' => 'unit',
                'stok_minimum' => 1,
            ])
            ->assertStatus(403);

        $this->actingAs($petugas)
            ->deleteJson("/api/items/{$item->id}")
            ->assertStatus(403);
    }

    public function test_admin_can_delete_unused_item_and_gets_409_if_in_use(): void
    {
        $admin = $this->makeUser('ADMIN');
        $category = Category::create(['nama_kategori' => 'Elektronik']);

        $unusedItem = Item::create([
            'kode_barang' => 'BRG-030',
            'nama_barang' => 'Kabel HDMI',
            'category_id' => $category->id,
            'satuan' => 'pcs',
            'stok_minimum' => 5,
        ]);

        // Hapus barang yang belum dipakai => 204
        $this->actingAs($admin)
            ->deleteJson("/api/items/{$unusedItem->id}")
            ->assertNoContent();

        $usedItem = Item::create([
            'kode_barang' => 'BRG-031',
            'nama_barang' => 'Router',
            'category_id' => $category->id,
            'satuan' => 'unit',
            'stok_minimum' => 2,
        ]);

        // Simulasikan transaksi memakai item ini
        $usedItem->transactions()->create([
            'user_id' => $admin->id,
            'jenis_transaksi' => 'MASUK',
            'jumlah' => 5,
            'stok_sebelum' => 0,
            'stok_sesudah' => 5,
            'tanggal_transaksi' => now(),
        ]);

        // Hapus barang yang sudah punya transaksi => 409 RESOURCE_IN_USE
        $this->actingAs($admin)
            ->deleteJson("/api/items/{$usedItem->id}")
            ->assertStatus(409)
            ->assertJsonPath('error.code', 'RESOURCE_IN_USE');
    }
}