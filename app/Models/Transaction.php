<?php

namespace App\Models;

use App\Enums\JenisTransaksi;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['item_id', 'supplier_id', 'user_id', 'jenis_transaksi', 'jumlah', 'tanggal_transaksi', 'keterangan'])]
class Transaction extends Model
{
    protected function casts(): array
    {
        return [
            'jenis_transaksi' => JenisTransaksi::class,
            'jumlah' => 'integer',
            'tanggal_transaksi' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stockHistory(): HasOne
    {
        return $this->hasOne(StockHistory::class);
    }
}
