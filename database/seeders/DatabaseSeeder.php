<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Password akun contoh dibaca dari SEED_PASSWORD. Di lokal boleh kosong,
        // di produksi wajib diisi agar tidak ada akun dengan password yang diketahui umum.
        $password = config('app.seed_password');

        if (blank($password)) {
            if (app()->isProduction()) {
                throw new RuntimeException('SEED_PASSWORD wajib diisi di produksi.');
            }

            $password = 'password123';
        }

        $hashPassword = Hash::make($password);

        // Akun Uji (sesuai Mockup)
        $adminId = DB::table('users')->insertGetId([
            'nama' => 'Administrator Utama',
            'email' => 'admin@inventaris.id',
            'password' => $hashPassword,
            'role' => 'ADMIN',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('users')->insert([
            'nama' => 'Budi Petugas Gudang',
            'email' => 'gudang@inventaris.id',
            'password' => $hashPassword,
            'role' => 'PETUGAS',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data Master Kategori
        $elektronikId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Perangkat keras dan aksesoris komputer',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $atkId = DB::table('categories')->insertGetId([
            'nama_kategori' => 'ATK',
            'deskripsi' => 'Alat tulis kantor dan kertas',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data Master Supplier
        $supplier1Id = DB::table('suppliers')->insertGetId([
            'nama_supplier' => 'PT Sumber Makmur Jaya',
            'kontak' => '081234567890',
            'alamat' => 'Jl. Soekarno Hatta No. 12, Bandung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $supplier2Id = DB::table('suppliers')->insertGetId([
            'nama_supplier' => 'CV Mitra Kertas Nusantara',
            'kontak' => '089876543210',
            'alamat' => 'Jl. Cibiru Raya No. 45, Bandung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Data Master Barang (4 Barang sesuai Mockup)
        $mouseId = DB::table('items')->insertGetId([
            'category_id' => $elektronikId,
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Mouse Wireless Logitech',
            'satuan' => 'pcs',
            'stok_saat_ini' => 15,
            'stok_minimum' => 5,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('items')->insert([
            'category_id' => $elektronikId,
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Keyboard Mechanical',
            'satuan' => 'pcs',
            'stok_saat_ini' => 0,
            'stok_minimum' => 5,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $kertasId = DB::table('items')->insertGetId([
            'category_id' => $atkId,
            'kode_barang' => 'BRG-003',
            'nama_barang' => 'Kertas A4 80gsm',
            'satuan' => 'rim',
            'stok_saat_ini' => 25,
            'stok_minimum' => 10,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $pensilId = DB::table('items')->insertGetId([
            'category_id' => $atkId,
            'kode_barang' => 'BRG-004',
            'nama_barang' => 'Pensil',
            'satuan' => 'pcs',
            'stok_saat_ini' => 4,
            'stok_minimum' => 20,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Contoh Transaksi Awal & Riwayat Pergerakan Stok
        $trx1Id = DB::table('transactions')->insertGetId([
            'item_id' => $mouseId,
            'supplier_id' => $supplier1Id,
            'user_id' => $adminId,
            'jenis_transaksi' => 'MASUK',
            'jumlah' => 15,
            'tanggal_transaksi' => now()->subDays(2),
            'keterangan' => 'Stok awal pengadaan perangkat',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('stock_histories')->insert([
            'transaction_id' => $trx1Id,
            'jumlah_perubahan' => 15,
            'stok_sebelum' => 0,
            'stok_sesudah' => 15,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $trx2Id = DB::table('transactions')->insertGetId([
            'item_id' => $kertasId,
            'supplier_id' => $supplier2Id,
            'user_id' => $adminId,
            'jenis_transaksi' => 'MASUK',
            'jumlah' => 25,
            'tanggal_transaksi' => now()->subDay(),
            'keterangan' => 'Penerimaan barang masuk',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('stock_histories')->insert([
            'transaction_id' => $trx2Id,
            'jumlah_perubahan' => 25,
            'stok_sebelum' => 0,
            'stok_sesudah' => 25,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $trx3Id = DB::table('transactions')->insertGetId([
            'item_id' => $pensilId,
            'supplier_id' => $supplier2Id,
            'user_id' => $adminId,
            'jenis_transaksi' => 'MASUK',
            'jumlah' => 4,
            'tanggal_transaksi' => now(),
            'keterangan' => 'Stok awal alat tulis',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('stock_histories')->insert([
            'transaction_id' => $trx3Id,
            'jumlah_perubahan' => 4,
            'stok_sebelum' => 0,
            'stok_sesudah' => 4,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
