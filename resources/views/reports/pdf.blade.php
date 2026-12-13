<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        p { margin: 0 0 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px; text-align: left; }
        th { background: #eee; }
        .angka { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi Inventaris</h1>
    <p>
        Periode: {{ $from ?? 'awal' }} s.d. {{ $to ?? 'sekarang' }}
        · Jenis: {{ $jenis ?? 'semua' }}
        · Dicetak: {{ $dicetak }} WIB
    </p>

    <table>
        <thead>
            <tr>
                <th>Tanggal (WIB)</th>
                <th>Jenis</th>
                <th>Barang</th>
                <th class="angka">Jumlah</th>
                <th class="angka">Stok Sebelum</th>
                <th class="angka">Stok Sesudah</th>
                <th>Supplier</th>
                <th>Petugas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td>{{ $t->tanggal_transaksi->timezone($zona)->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->jenis_transaksi->value }}</td>
                    <td>{{ $t->item->kode_barang }} - {{ $t->item->nama_barang }}</td>
                    <td class="angka">{{ $t->jumlah }} {{ $t->item->satuan }}</td>
                    <td class="angka">{{ $t->stockHistory?->stok_sebelum }}</td>
                    <td class="angka">{{ $t->stockHistory?->stok_sesudah }}</td>
                    <td>{{ $t->supplier?->nama_supplier ?? '-' }}</td>
                    <td>{{ $t->user->nama }}</td>
                    <td>{{ $t->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
