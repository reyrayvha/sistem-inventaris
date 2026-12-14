<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockHistory;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private Item $item;

    private Supplier $supplier;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->create();
        $this->supplier = Supplier::create(['nama_supplier' => 'PT Contoh', 'kontak' => '080']);
        $this->item = Category::create(['nama_kategori' => 'ATK'])->items()->create([
            'kode_barang' => 'BRG-001', 'nama_barang' => 'Kertas', 'satuan' => 'rim', 'stok_minimum' => 2,
        ]);
        $this->actingAs($this->petugas);
    }

    private function masuk(int $jumlah)
    {
        return $this->postJson('/api/transactions/in', [
            'item_id' => $this->item->id, 'supplier_id' => $this->supplier->id, 'jumlah' => $jumlah,
        ]);
    }

    private function keluar(int $jumlah)
    {
        return $this->postJson('/api/transactions/out', [
            'item_id' => $this->item->id, 'jumlah' => $jumlah, 'keterangan' => 'Permintaan divisi',
        ]);
    }

    private function sesuaikan(int $stokAktual)
    {
        return $this->postJson('/api/transactions/adjustment', [
            'item_id' => $this->item->id, 'stok_aktual' => $stokAktual, 'keterangan' => 'Hitung ulang',
        ]);
    }

    private function stok(): int
    {
        return $this->item->fresh()->stok_saat_ini;
    }

    public function test_barang_masuk_menambah_stok_dan_menulis_riwayat(): void
    {
        $this->masuk(10)
            ->assertCreated()
            ->assertJsonPath('data.jenis_transaksi', 'MASUK')
            ->assertJsonPath('data.supplier.nama_supplier', 'PT Contoh')
            ->assertJsonPath('data.user.id', $this->petugas->id)
            ->assertJsonPath('data.stok_sebelum', 0)
            ->assertJsonPath('data.stok_sesudah', 10);

        $this->assertSame(10, $this->stok());
        $this->assertDatabaseHas('stock_histories', ['jumlah_perubahan' => 10, 'stok_sebelum' => 0, 'stok_sesudah' => 10]);
    }

    public function test_barang_keluar_mengurangi_stok_sampai_boleh_habis(): void
    {
        $this->masuk(10);

        $this->keluar(10)->assertCreated()->assertJsonPath('data.supplier', null)->assertJsonPath('data.jumlah', 10);

        $this->assertSame(0, $this->stok());
        $this->assertDatabaseHas('stock_histories', ['jumlah_perubahan' => -10]);
    }

    public function test_stok_kurang_ditolak_tanpa_mengubah_apa_pun(): void
    {
        $this->masuk(3);

        $this->keluar(4)->assertStatus(409)->assertJsonPath('error.code', 'INSUFFICIENT_STOCK');

        $this->assertSame(3, $this->stok());
        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseCount('stock_histories', 1);
    }

    public function test_penyesuaian_turun_dan_naik(): void
    {
        $this->masuk(10);

        $this->sesuaikan(7)->assertCreated()->assertJsonPath('data.jumlah', 3)->assertJsonPath('data.stok_sesudah', 7);
        $this->sesuaikan(12)->assertCreated()->assertJsonPath('data.jumlah', 5);

        $this->assertSame(12, $this->stok());
        $this->assertDatabaseHas('stock_histories', ['jumlah_perubahan' => -3]);
    }

    public function test_penyesuaian_tanpa_selisih_ditolak(): void
    {
        $this->sesuaikan(0)->assertStatus(409)->assertJsonPath('error.code', 'NO_STOCK_CHANGE');
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_input_salah_ditolak(): void
    {
        $this->masuk(0)->assertStatus(422);
        $this->keluar(-5)->assertStatus(422);
        $this->postJson('/api/transactions/in', ['item_id' => 999, 'jumlah' => 1.5])
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['item_id', 'supplier_id', 'jumlah']]]);
        $this->postJson('/api/transactions/out', ['item_id' => $this->item->id, 'jumlah' => 1])
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['keterangan']]]);
    }

    public function test_stok_tidak_bisa_dipalsukan_dari_request(): void
    {
        $this->postJson('/api/transactions/in', [
            'item_id' => $this->item->id, 'supplier_id' => $this->supplier->id, 'jumlah' => 1,
            'stok_sesudah' => 999, 'user_id' => 999,
        ])->assertCreated()->assertJsonPath('data.stok_sesudah', 1)->assertJsonPath('data.user.id', $this->petugas->id);
    }

    public function test_gagal_di_tengah_proses_membatalkan_semuanya(): void
    {
        StockHistory::creating(fn () => throw new RuntimeException('gagal disengaja'));

        $this->masuk(10)->assertStatus(500);

        $this->assertSame(0, $this->stok());
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transaksi_dan_riwayat_tidak_bisa_diubah_atau_dihapus(): void
    {
        $this->masuk(10);

        foreach (['transactions', 'stock_histories'] as $tabel) {
            foreach ([fn () => DB::table($tabel)->update(['id' => 999]), fn () => DB::table($tabel)->delete()] as $aksi) {
                try {
                    $aksi();
                    $this->fail("$tabel seharusnya terkunci");
                } catch (QueryException $e) {
                    $this->assertStringContainsString('permanen', $e->getMessage());
                }
            }
        }
    }

    public function test_database_menolak_stok_negatif(): void
    {
        $this->expectException(QueryException::class);

        DB::table('items')->update(['stok_saat_ini' => -1]);
    }
}
