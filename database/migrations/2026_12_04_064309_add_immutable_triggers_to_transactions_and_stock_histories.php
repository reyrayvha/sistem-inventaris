<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Mencegah UPDATE dan DELETE pada tabel transactions
        DB::unprepared("
            CREATE TRIGGER prevent_transactions_update
            BEFORE UPDATE ON transactions
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data transaksi bersifat permanen dan tidak dapat diubah.';
            END
        ");

        DB::unprepared("
            CREATE TRIGGER prevent_transactions_delete
            BEFORE DELETE ON transactions
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data transaksi bersifat permanen dan tidak dapat dihapus.';
            END
        ");

        // Mencegah UPDATE dan DELETE pada tabel stock_histories
        DB::unprepared("
            CREATE TRIGGER prevent_stock_histories_update
            BEFORE UPDATE ON stock_histories
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Riwayat pergerakan stok bersifat permanen dan tidak dapat diubah.';
            END
        ");

        DB::unprepared("
            CREATE TRIGGER prevent_stock_histories_delete
            BEFORE DELETE ON stock_histories
            FOR EACH ROW
            BEGIN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Riwayat pergerakan stok bersifat permanen dan tidak dapat dihapus.';
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_transactions_update');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_transactions_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_stock_histories_update');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_stock_histories_delete');
    }
};