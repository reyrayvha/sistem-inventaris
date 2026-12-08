<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['data' => ['status' => 'ok']]));

Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Harus login dan akunnya aktif.
Route::middleware(['auth:sanctum', 'aktif'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Khusus Admin: endpoint kelola data ditaruh di sini.
    Route::middleware('admin')->group(function () {
        //
    });
});
