<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['data' => ['status' => 'ok']]));

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Harus login dan akunnya aktif.
Route::middleware(['auth:sanctum', 'aktif'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Semua yang sudah login boleh melihat daftar supplier.
    Route::get('/suppliers', [SupplierController::class, 'index']);

    // Transaksi stok: Admin dan Petugas. Tidak ada alamat untuk ubah atau hapus.
    Route::post('/transactions/in', [TransactionController::class, 'in']);
    Route::post('/transactions/out', [TransactionController::class, 'out']);
    Route::post('/transactions/adjustment', [TransactionController::class, 'adjustment']);

    // Khusus Admin: endpoint kelola data ditaruh di sini.
    Route::middleware('admin')->group(function () {
        Route::apiResource('suppliers', SupplierController::class)->only(['store', 'update', 'destroy']);
    });
});
