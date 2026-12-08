<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockAdjustmentRequest;
use App\Http\Requests\StockInRequest;
use App\Http\Requests\StockOutRequest;
use App\Http\Resources\TransactionResource;
use App\Services\StockService;

// Controller hanya menerima input; aturan stok ada di StockService.
class TransactionController extends Controller
{
    public function __construct(private readonly StockService $stok) {}

    public function in(StockInRequest $request): TransactionResource
    {
        $data = $request->validated();

        return new TransactionResource($this->stok->masuk(
            $request->user(), $data['item_id'], $data['supplier_id'], $data['jumlah'], $data['keterangan'] ?? null,
        ));
    }

    public function out(StockOutRequest $request): TransactionResource
    {
        $data = $request->validated();

        return new TransactionResource($this->stok->keluar(
            $request->user(), $data['item_id'], $data['jumlah'], $data['keterangan'],
        ));
    }

    public function adjustment(StockAdjustmentRequest $request): TransactionResource
    {
        $data = $request->validated();

        return new TransactionResource($this->stok->sesuaikan(
            $request->user(), $data['item_id'], $data['stok_aktual'], $data['keterangan'],
        ));
    }
}
