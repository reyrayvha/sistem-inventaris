<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    private Item $mouse;

    private Item $kertas;

    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->create(['nama' => 'Petugas Gudang']);
        $this->supplier = Supplier::create(['nama_supplier' => 'PT Contoh', 'kontak' => '080']);
        $kategori = Category::create(['nama_kategori' => 'ATK']);
        $this->mouse = $kategori->items()->create(['kode_barang' => 'BRG-001', 'nama_barang' => 'Mouse', 'satuan' => 'pcs', 'stok_minimum' => 5]);
        $this->kertas = $kategori->items()->create(['kode_barang' => 'BRG-002', 'nama_barang' => 'Kertas', 'satuan' => 'rim', 'stok_minimum' => 2]);
        $this->actingAs($this->petugas);
    }

    private function stok(): StockService
    {
        return app(StockService::class);
    }

    // 4 Des 17:30 UTC = 5 Des 00:30 WIB; 5 Des 10:00 UTC = 5 Des 17:00 WIB.
    private function isiData(): void
    {
        $this->travelTo('2026-12-04 17:30:00');
        $this->stok()->masuk($this->petugas, $this->mouse->id, $this->supplier->id, 10);
        $this->travelTo('2026-12-05 10:00:00');
        $this->stok()->keluar($this->petugas, $this->mouse->id, 7, 'Permintaan divisi');
        $this->travelTo('2026-12-06 03:00:00');
        $this->stok()->masuk($this->petugas, $this->kertas->id, $this->supplier->id, 20, '=1+1');
        $this->travelBack();
    }

    public function test_riwayat_terbaru_dulu_dengan_halaman(): void
    {
        $this->isiData();

        $this->getJson('/api/histories?per_page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta', ['current_page' => 1, 'per_page' => 2, 'total' => 3, 'last_page' => 2])
            ->assertJsonPath('data.0.item.kode_barang', 'BRG-002')
            ->assertJsonPath('data.0.tanggal_transaksi', '2026-12-06T03:00:00Z')
            ->assertJsonPath('data.1.jenis_transaksi', 'KELUAR')
            ->assertJsonPath('data.1.jumlah_perubahan', -7)
            ->assertJsonPath('data.1.stok_sebelum', 10)
            ->assertJsonPath('data.1.stok_sesudah', 3)
            ->assertJsonPath('data.1.user.nama', 'Petugas Gudang');
    }

    public function test_riwayat_bisa_difilter(): void
    {
        $this->isiData();

        $this->getJson('/api/histories?jenis=MASUK')->assertJsonPath('meta.total', 2);
        $this->getJson("/api/histories?item_id={$this->mouse->id}")->assertJsonPath('meta.total', 2);
        $this->getJson('/api/histories?jenis=SALAH&per_page=500')
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['jenis', 'per_page']]]);
    }

    public function test_dashboard_menghitung_ringkasan(): void
    {
        $this->isiData();

        $this->getJson('/api/dashboard/summary')
            ->assertOk()
            ->assertJsonPath('data.total_barang', 2)
            ->assertJsonPath('data.total_supplier', 1)
            ->assertJsonPath('data.total_riwayat', 3)
            ->assertJsonPath('data.total_stok_minimum', 1)
            ->assertJsonPath('data.barang_stok_minimum.0.kode_barang', 'BRG-001')
            ->assertJsonPath('data.barang_stok_minimum.0.status', 'MINIMUM');
    }

    public function test_filter_tanggal_laporan_memakai_wib(): void
    {
        $this->isiData();

        // Transaksi 00:30 WIB tanggal 5 ikut tanggal 5, bukan tanggal 4.
        $this->getJson('/api/reports?from=2026-12-05&to=2026-12-05')
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('data.0.jenis_transaksi', 'KELUAR')
            ->assertJsonPath('data.1.stok_sesudah', 10);

        $this->getJson('/api/reports?to=2026-12-04')->assertJsonPath('meta.total', 0);
        $this->getJson('/api/reports?jenis=MASUK')->assertJsonPath('meta.total', 2);
    }

    public function test_tanggal_akhir_sebelum_awal_ditolak(): void
    {
        $this->getJson('/api/reports?from=2026-12-05&to=2026-12-01')
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['to']]]);
        $this->getJson('/api/reports?from=05-12-2026')->assertStatus(422);
    }

    public function test_ekspor_pdf(): void
    {
        $this->isiData();

        $response = $this->get('/api/reports/export?format=pdf&from=2026-12-05');

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_ekspor_excel_tidak_menjalankan_rumus(): void
    {
        $this->isiData();

        $response = $this->get('/api/reports/export?format=xlsx');

        $response->assertOk();
        $this->assertStringContainsString('.xlsx', $response->headers->get('content-disposition'));

        $sheet = IOFactory::load($response->baseResponse->getFile()->getPathname())->getActiveSheet();
        $this->assertSame('Tanggal (WIB)', $sheet->getCell('A1')->getValue());
        $this->assertSame('06/12/2026 10:00', $sheet->getCell('A2')->getValue());
        $this->assertSame('=1+1', $sheet->getCell('K2')->getValue());
        $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('K2')->getDataType());
        $this->assertSame(DataType::TYPE_NUMERIC, $sheet->getCell('E2')->getDataType());
    }

    public function test_ekspor_wajib_memilih_format(): void
    {
        $this->getJson('/api/reports/export?format=docx')
            ->assertStatus(422)->assertJsonStructure(['error' => ['fields' => ['format']]]);
    }

    public function test_belum_login_ditolak(): void
    {
        auth()->logout();

        foreach (['/api/histories', '/api/reports', '/api/dashboard/summary', '/api/reports/export?format=pdf'] as $url) {
            $this->getJson($url)->assertUnauthorized();
        }
    }
}
