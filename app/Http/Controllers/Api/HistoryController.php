<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HistoryFilterRequest;
use App\Http\Resources\HistoryResource;
use App\Models\StockHistory;
use Illuminate\Http\JsonResponse;

class HistoryController extends Controller
{
    // GET /api/histories: riwayat pergerakan stok, terbaru dulu.
    public function index(HistoryFilterRequest $request): JsonResponse
    {
        $filter = $request->validated();

        $halaman = StockHistory::query()
            ->select('stock_histories.*')
            // Join agar bisa difilter dan diurutkan berdasarkan data transaksinya.
            ->join('transactions', 'transactions.id', '=', 'stock_histories.transaction_id')
            ->when($filter['jenis'] ?? null, fn ($q, $jenis) => $q->where('transactions.jenis_transaksi', $jenis))
            ->when($filter['item_id'] ?? null, fn ($q, $id) => $q->where('transactions.item_id', $id))
            ->orderByDesc('transactions.tanggal_transaksi')
            ->orderByDesc('stock_histories.id')
            ->with(['transaction.item', 'transaction.user'])
            ->paginate($filter['per_page'] ?? 20);

        return $this->paginated($halaman, HistoryResource::class);
    }
}
