<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Services\ReportService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class TransactionsExport extends DefaultValueBinder implements FromArray, ShouldAutoSize, WithCustomValueBinder, WithHeadings
{
    /** @param  Collection<int, Transaction>  $transaksi */
    public function __construct(private readonly Collection $transaksi) {}

    public function headings(): array
    {
        return ['Tanggal (WIB)', 'Jenis', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Satuan', 'Stok Sebelum', 'Stok Sesudah', 'Supplier', 'Petugas', 'Keterangan'];
    }

    public function array(): array
    {
        return $this->transaksi->map(fn (Transaction $t) => [
            $t->tanggal_transaksi->timezone(ReportService::ZONA_WAKTU)->format('d/m/Y H:i'),
            $t->jenis_transaksi->value,
            $t->item->kode_barang,
            $t->item->nama_barang,
            $t->jumlah,
            $t->item->satuan,
            $t->stockHistory?->stok_sebelum,
            $t->stockHistory?->stok_sesudah,
            $t->supplier?->nama_supplier,
            $t->user->nama,
            $t->keterangan,
        ])->all();
    }

    // Teks selalu disimpan sebagai teks, agar isian seperti "=1+1" tidak dijalankan Excel sebagai rumus.
    public function bindValue(Cell $cell, mixed $value): bool
    {
        $cell->setValueExplicit($value ?? '', is_int($value) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);

        return true;
    }
}
