<?php

namespace App\Services;

use App\Enums\JenisTransaksi;
use App\Exceptions\ApiException;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat stok boleh berubah.
 */
class StockService
{
    private const BATAS_STOK = 2147483647; // nilai terbesar kolom INT

    public function masuk(User $user, int $itemId, int $supplierId, int $jumlah, ?string $keterangan = null): Transaction
    {
        return $this->catat($user, $itemId, JenisTransaksi::Masuk, fn () => $jumlah, $keterangan, $supplierId);
    }

    public function keluar(User $user, int $itemId, int $jumlah, string $keterangan): Transaction
    {
        return $this->catat($user, $itemId, JenisTransaksi::Keluar, function (int $stok) use ($jumlah) {
            if ($jumlah > $stok) {
                throw new ApiException(409, 'INSUFFICIENT_STOCK', "Stok tidak cukup. Stok saat ini $stok.");
            }

            return -$jumlah;
        }, $keterangan);
    }

    public function sesuaikan(User $user, int $itemId, int $stokAktual, string $keterangan): Transaction
    {
        return $this->catat($user, $itemId, JenisTransaksi::Penyesuaian, function (int $stok) use ($stokAktual) {
            if ($stokAktual === $stok) {
                throw new ApiException(409, 'NO_STOCK_CHANGE', 'Stok aktual sama dengan stok tercatat.');
            }

            return $stokAktual - $stok;
        }, $keterangan);
    }

    /**
     * @param  Closure(int): int  $hitungPerubahan  menerima stok saat ini, mengembalikan selisih (+/-)
     */
    private function catat(
        User $user,
        int $itemId,
        JenisTransaksi $jenis,
        Closure $hitungPerubahan,
        ?string $keterangan,
        ?int $supplierId = null,
    ): Transaction {
        // Semua langkah berhasil bersama, atau dibatalkan bersama.
        return DB::transaction(function () use ($user, $itemId, $jenis, $hitungPerubahan, $keterangan, $supplierId) {
            // Kunci baris barang: transaksi lain untuk barang ini harus menunggu.
            $item = Item::query()->lockForUpdate()->findOrFail($itemId);

            $sebelum = $item->stok_saat_ini;
            $perubahan = $hitungPerubahan($sebelum);
            $sesudah = $sebelum + $perubahan;

            if ($sesudah > self::BATAS_STOK) {
                throw ValidationException::withMessages(['jumlah' => 'Jumlah membuat stok melebihi batas.']);
            }

            $transaksi = Transaction::create([
                'item_id' => $item->id,
                'supplier_id' => $supplierId,
                'user_id' => $user->id,
                'jenis_transaksi' => $jenis,
                'jumlah' => abs($perubahan),
                'tanggal_transaksi' => now(),
                'keterangan' => $keterangan,
            ]);

            $item->forceFill(['stok_saat_ini' => $sesudah])->save();

            $transaksi->stockHistory()->create([
                'jumlah_perubahan' => $perubahan,
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
            ]);

            return $transaksi->load(['item', 'supplier', 'user', 'stockHistory']);
        }, attempts: 3);
    }
}
