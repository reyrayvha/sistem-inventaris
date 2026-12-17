<?php

use Illuminate\Support\Facades\Route;

// Route di sini hanya menampilkan halaman. Datanya diambil JavaScript dari /api.
Route::redirect('/', '/dashboard');

Route::view('/login', 'auth.login')->middleware('guest')->name('login');

// Harus login dan akunnya aktif.
Route::middleware(['auth', 'aktif'])->group(function () {
    Route::view('/dashboard', 'dashboard.index')->name('dashboard');
    Route::view('/items', 'items.index');
    Route::view('/suppliers', 'suppliers.index');
    Route::view('/transactions/stock-in', 'transactions.stock-in');
    Route::view('/transactions/stock-out', 'transactions.stock-out');
    Route::view('/stock', 'stock.index');
    Route::view('/histories', 'histories.index');
    Route::view('/reports', 'reports.index');

    // Khusus Admin.
    Route::view('/users', 'users.index')->middleware('admin');
});
