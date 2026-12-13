<?php

namespace Tests\Feature;

use App\Enums\JenisTransaksi;
use App\Exceptions\ApiException;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = ['nama_supplier' => 'PT Contoh', 'kontak' => '080000000000', 'alamat' => 'Bandung'];

    private function admin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_menambah_mengubah_dan_menghapus_supplier(): void
    {
        $id = $this->admin()->postJson('/api/suppliers', self::DATA)
            ->assertCreated()->assertJsonPath('data.nama_supplier', 'PT Contoh')->json('data.id');

        $this->putJson("/api/suppliers/$id", ['nama_supplier' => 'PT Baru', 'kontak' => '081'])
            ->assertOk()->assertJsonPath('data.nama_supplier', 'PT Baru');

        $this->deleteJson("/api/suppliers/$id")->assertNoContent();
        $this->assertDatabaseMissing('suppliers', ['id' => $id]);
    }

    public function test_daftar_supplier_urut_nama(): void
    {
        Supplier::create(['nama_supplier' => 'Zeta'] + self::DATA);
        Supplier::create(['nama_supplier' => 'Alfa'] + self::DATA);

        $this->actingAs(User::factory()->create())->getJson('/api/suppliers')
            ->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('data.0.nama_supplier', 'Alfa');
    }

    public function test_nama_dan_kontak_wajib_diisi(): void
    {
        $this->admin()->postJson('/api/suppliers', [])
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['nama_supplier', 'kontak']]]);
    }

    public function test_petugas_tidak_bisa_mengubah_supplier(): void
    {
        $supplier = Supplier::create(self::DATA);
        $this->actingAs(User::factory()->create());

        $this->postJson('/api/suppliers', self::DATA)->assertForbidden();
        $this->putJson("/api/suppliers/{$supplier->id}", self::DATA)->assertForbidden();
        $this->deleteJson("/api/suppliers/{$supplier->id}")->assertForbidden();
        $this->assertDatabaseCount('suppliers', 1);
    }

    public function test_belum_login_ditolak(): void
    {
        $this->getJson('/api/suppliers')->assertUnauthorized();
    }

    public function test_supplier_yang_punya_transaksi_tidak_bisa_dihapus(): void
    {
        $supplier = Supplier::create(self::DATA);
        $item = Category::create(['nama_kategori' => 'ATK'])->items()->create([
            'kode_barang' => 'BRG-001', 'nama_barang' => 'Kertas', 'satuan' => 'rim', 'stok_minimum' => 1,
        ]);
        $supplier->transactions()->create([
            'item_id' => $item->id,
            'user_id' => User::factory()->create()->id,
            'jenis_transaksi' => JenisTransaksi::Masuk,
            'jumlah' => 5,
            'tanggal_transaksi' => now(),
        ]);

        Exceptions::fake();

        $this->admin()->deleteJson("/api/suppliers/{$supplier->id}")
            ->assertStatus(409)->assertJsonPath('error.code', 'RESOURCE_IN_USE');

        Exceptions::assertNotReported(ApiException::class);
    }
}
