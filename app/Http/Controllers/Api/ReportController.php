<?php

namespace App\Http\Controllers\Api;

use App\Exports\TransactionsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportExportRequest;
use App\Http\Requests\ReportFilterRequest;
use App\Http\Resources\TransactionResource;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    // Batas baris ekspor, agar server tidak kehabisan memori.
    private const BATAS_EKSPOR = 5000;

    public function __construct(private readonly ReportService $laporan) {}

    // GET /api/reports: rekap transaksi berhalaman.
    public function index(ReportFilterRequest $request): JsonResponse
    {
        $filter = $request->validated();

        return $this->paginated(
            $this->laporan->query($filter)->paginate($filter['per_page'] ?? 20),
            TransactionResource::class,
        );
    }

    // GET /api/reports/export?format=pdf|xlsx: unduh laporan tanpa halaman.
    public function export(ReportExportRequest $request): Response
    {
        $filter = $request->validated();
        $query = $this->laporan->query($filter);

        if ($query->clone()->count() > self::BATAS_EKSPOR) {
            throw ValidationException::withMessages([
                'from' => 'Data terlalu banyak untuk diekspor. Persempit rentang tanggal.',
            ]);
        }

        $transaksi = $query->get();
        $namaFile = 'laporan-transaksi-'.now(ReportService::ZONA_WAKTU)->format('Ymd-His');

        if ($filter['format'] === 'xlsx') {
            return Excel::download(new TransactionsExport($transaksi), "$namaFile.xlsx", ExcelWriter::XLSX);
        }

        return Pdf::loadView('reports.pdf', [
            'transaksi' => $transaksi,
            'from' => $filter['from'] ?? null,
            'to' => $filter['to'] ?? null,
            'jenis' => $filter['jenis'] ?? null,
            'zona' => ReportService::ZONA_WAKTU,
            'dicetak' => now(ReportService::ZONA_WAKTU)->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape')->download("$namaFile.pdf");
    }
}
