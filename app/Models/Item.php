<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// stok_saat_ini sengaja tidak fillable: stok hanya berubah lewat transaksi.
#[Fillable(['category_id', 'kode_barang', 'nama_barang', 'satuan', 'stok_minimum'])]
class Item extends Model
{
    protected $attributes = [
        'stok_saat_ini' => 0,
    ];

    protected function casts(): array
    {
        return [
            'stok_saat_ini' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
