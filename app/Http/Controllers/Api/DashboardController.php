<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Models\StockHistory;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    // GET /api/dashboard/summary: angka kartu dan daftar barang yang stoknya menipis.
    public function summary(): JsonResponse
    {
        $stokMinimum = Item::query()
            ->with('category')
            ->whereColumn('stok_saat_ini', '<=', 'stok_minimum')
            ->orderBy('kode_barang')
            ->get();

        return response()->json(['data' => [
            'total_barang' => Item::count(),
            'total_supplier' => Supplier::count(),
            'total_riwayat' => StockHistory::count(),
            'total_stok_minimum' => $stokMinimum->count(),
            'barang_stok_minimum' => ItemResource::collection($stokMinimum)->resolve(),
        ]]);
    }
}
