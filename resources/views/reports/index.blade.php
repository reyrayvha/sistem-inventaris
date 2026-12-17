<x-app-layout title="Laporan Inventaris">
    <div class="max-w-6xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Laporan Inventaris</h1>
                <p class="mt-0.5 text-xs text-slate-500">Rekap transaksi barang masuk dan keluar berdasarkan periode</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/reports/pdf') }}" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-medium text-white hover:bg-rose-700 transition">
                    📄 Unduh PDF
                </a>
                <a href="{{ url('/reports/excel') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700 transition">
                    📊 Unduh Excel
                </a>
            </div>
        </div>

        <form method="GET" class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-[11px] font-medium text-slate-600">Jenis Transaksi</label>
                <select name="type" onchange="this.form.submit()" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <option value="">Semua Transaksi</option>
                    <option value="in" @selected(request('type') === 'in')>Barang Masuk</option>
                    <option value="out" @selected(request('type') === 'out')>Barang Keluar</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-600">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" onchange="this.form.submit()" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-600">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" onchange="this.form.submit()" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
            </div>
        </form>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3">Barang</th>
                        <th class="py-2.5 px-3">Jenis</th>
                        <th class="py-2.5 px-3">Jumlah</th>
                        <th class="py-2.5 px-3">Supplier</th>
                        <th class="py-2.5 px-3">Keterangan</th>
                        <th class="py-2.5 px-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($transactions ?? [] as $trx)
                        <tr>
                            <td class="py-3 px-3 text-slate-500">{{ $trx->created_at->format('j/n/Y') }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[{{ $trx->item->code }}] {{ $trx->item->name }}</td>
                            <td class="py-3 px-3 text-[11px] font-semibold uppercase text-slate-700">{{ $trx->type === 'in' ? 'MASUK' : 'KELUAR' }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $trx->quantity }} {{ $trx->item->unit }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $trx->supplier->name ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $trx->notes ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-600">{{ $trx->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 px-3 text-slate-500">3/12/2026</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[BRG-004] Pensil</td>
                            <td class="py-3 px-3 text-[11px] font-semibold uppercase text-slate-700">KELUAR</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">30 pcs</td>
                            <td class="py-3 px-3 text-slate-500">-</td>
                            <td class="py-3 px-3 text-slate-500">Pengeluaran barang</td>
                            <td class="py-3 px-3 text-slate-600">Administrator Utama</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 text-slate-500">3/12/2026</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[BRG-004] Pensil</td>
                            <td class="py-3 px-3 text-[11px] font-semibold uppercase text-slate-700">MASUK</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">20 pcs</td>
                            <td class="py-3 px-3 text-slate-500">CV Mitra Kertas Nusantara</td>
                            <td class="py-3 px-3 text-slate-500">Penerimaan barang masuk</td>
                            <td class="py-3 px-3 text-slate-600">Administrator Utama</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>