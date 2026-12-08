<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jenis_transaksi' => $this->jenis_transaksi,
            'jumlah' => $this->jumlah,
            'tanggal_transaksi' => $this->tanggal_transaksi->utc()->format('Y-m-d\TH:i:s\Z'),
            'keterangan' => $this->keterangan,
            'item' => $this->item->only(['id', 'kode_barang', 'nama_barang', 'satuan']),
            'supplier' => $this->supplier?->only(['id', 'nama_supplier']),
            'user' => $this->user->only(['id', 'nama']),
            'stok_sebelum' => $this->stockHistory?->stok_sebelum,
            'stok_sesudah' => $this->stockHistory?->stok_sesudah,
        ];
    }
}
