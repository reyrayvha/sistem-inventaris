<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\ItemController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['data' => ['status' => 'ok']]));

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Harus login dan akunnya aktif.
Route::middleware(['auth:sanctum', 'aktif'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/items', [ItemController::class, 'index']);
    Route::get('/items/{item}', [ItemController::class, 'show']);

    // Semua yang sudah login boleh melihat daftar supplier.
    Route::get('/suppliers', [SupplierController::class, 'index']);

    // Transaksi stok: Admin dan Petugas. Tidak ada alamat untuk ubah atau hapus.
    Route::post('/transactions/in', [TransactionController::class, 'in']);
    Route::post('/transactions/out', [TransactionController::class, 'out']);
    Route::post('/transactions/adjustment', [TransactionController::class, 'adjustment']);

    // Pemantauan dan laporan: Admin dan Petugas.
    Route::get('/histories', [HistoryController::class, 'index']);
    Route::get('/dashboard/summary', [DashboardController::class, 'summary']);
    Route::get('/reports', [ReportController::class, 'index']);
    // Ekspor berat, jadi dibatasi 10 kali per menit.
    Route::get('/reports/export', [ReportController::class, 'export'])->middleware('throttle:10,1');

    // Khusus Admin: endpoint kelola data ditaruh di sini.
    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus']);
        Route::patch('/users/{user}/password', [UserController::class, 'resetPassword']);

        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        Route::post('/items', [ItemController::class, 'store']);
        Route::put('/items/{item}', [ItemController::class, 'update']);
        Route::delete('/items/{item}', [ItemController::class, 'destroy']);

        Route::apiResource('suppliers', SupplierController::class)->only(['store', 'update', 'destroy']);
    });
});
