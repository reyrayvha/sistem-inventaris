<?php

namespace App\Services;

use App\Models\Transaction;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;

class ReportService
{
    public const ZONA_WAKTU = 'Asia/Jakarta';

    /**
     * Query transaksi sesuai filter laporan, terbaru dulu.
     * Tanggal disimpan dalam UTC, sedangkan filter from/to dibaca sebagai WIB.
     *
     * @param  array{jenis?: string|null, from?: string|null, to?: string|null}  $filter
     */
    public function query(array $filter): Builder
    {
        return Transaction::query()
            ->with(['item', 'supplier', 'user', 'stockHistory'])
            ->when($filter['jenis'] ?? null, fn ($q, $jenis) => $q->where('jenis_transaksi', $jenis))
            ->when($filter['from'] ?? null, fn ($q, $tanggal) => $q->where(
                'tanggal_transaksi', '>=', CarbonImmutable::parse($tanggal, self::ZONA_WAKTU)->startOfDay()->utc(),
            ))
            ->when($filter['to'] ?? null, fn ($q, $tanggal) => $q->where(
                'tanggal_transaksi', '<=', CarbonImmutable::parse($tanggal, self::ZONA_WAKTU)->endOfDay()->utc(),
            ))
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id');
    }
}
