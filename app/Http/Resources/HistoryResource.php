<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Satu baris riwayat stok. Waktu, jenis, barang, dan pengguna diambil dari transaksinya.
class HistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $transaksi = $this->transaction;

        return [
            'id' => $this->id,
            'tanggal_transaksi' => $transaksi->tanggal_transaksi->utc()->format('Y-m-d\TH:i:s\Z'),
            'jenis_transaksi' => $transaksi->jenis_transaksi,
            'item' => $transaksi->item->only(['id', 'kode_barang', 'nama_barang', 'satuan']),
            'jumlah_perubahan' => $this->jumlah_perubahan,
            'stok_sebelum' => $this->stok_sebelum,
            'stok_sesudah' => $this->stok_sesudah,
            'user' => $transaksi->user->only(['id', 'nama']),
        ];
    }
}
