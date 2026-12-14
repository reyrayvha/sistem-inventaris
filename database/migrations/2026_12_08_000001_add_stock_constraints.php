<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Pengaman lapis kedua: database ikut menolak walaupun kode PHP keliru.
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE items ADD CONSTRAINT items_stok_saat_ini_check CHECK (stok_saat_ini >= 0)');
        DB::statement('ALTER TABLE items ADD CONSTRAINT items_stok_minimum_check CHECK (stok_minimum >= 0)');
        DB::statement('ALTER TABLE transactions ADD CONSTRAINT transactions_jumlah_check CHECK (jumlah > 0)');

        // Satu transaksi hanya boleh punya satu riwayat.
        Schema::table('stock_histories', fn (Blueprint $table) => $table->unique('transaction_id'));
    }

    public function down(): void
    {
        // Foreign key butuh index, jadi disediakan index biasa sebelum unique dilepas.
        Schema::table('stock_histories', function (Blueprint $table) {
            $table->index('transaction_id');
            $table->dropUnique(['transaction_id']);
        });

        DB::statement('ALTER TABLE transactions DROP CONSTRAINT transactions_jumlah_check');
        DB::statement('ALTER TABLE items DROP CONSTRAINT items_stok_minimum_check');
        DB::statement('ALTER TABLE items DROP CONSTRAINT items_stok_saat_ini_check');
    }
};
