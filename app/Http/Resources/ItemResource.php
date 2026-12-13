<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $stokSaatIni = (int) ($this->stok_saat_ini ?? 0);
        $stokMinimum = (int) ($this->stok_minimum ?? 0);
        $status = $stokSaatIni <= $stokMinimum ? 'MINIMUM' : 'AMAN';

        return [
            'id' => $this->id,
            'kode_barang' => $this->kode_barang,
            'nama_barang' => $this->nama_barang,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'nama_kategori' => $this->category->nama_kategori,
            ], fn () => $this->category ? [
                'id' => $this->category->id,
                'nama_kategori' => $this->category->nama_kategori,
            ] : null),
            'satuan' => $this->satuan,
            'stok_saat_ini' => $stokSaatIni,
            'stok_minimum' => $stokMinimum,
            'status' => $status,
        ];
    }
}