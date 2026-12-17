<x-app-layout title="Laporan Inventaris" page="reports">
    <div class="max-w-6xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Laporan Inventaris</h1>
                <p class="mt-0.5 text-xs text-slate-500">Rekap transaksi barang masuk, keluar, dan penyesuaian berdasarkan periode</p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" data-unduh="pdf" class="rounded-lg bg-rose-600 px-4 py-2 text-xs font-medium text-white hover:bg-rose-700 transition cursor-pointer">
                    📄 Unduh PDF
                </button>
                <button type="button" data-unduh="xlsx" class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-medium text-white hover:bg-emerald-700 transition cursor-pointer">
                    📊 Unduh Excel
                </button>
            </div>
        </div>

        <form id="filter-laporan" class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="jenis" class="block text-[11px] font-medium text-slate-600">Jenis Transaksi</label>
                <select id="jenis" name="jenis" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <option value="">Semua Transaksi</option>
                    <option value="MASUK">Barang Masuk</option>
                    <option value="KELUAR">Barang Keluar</option>
                    <option value="PENYESUAIAN">Penyesuaian</option>
                </select>
            </div>

            <div>
                <label for="from" class="block text-[11px] font-medium text-slate-600">Dari Tanggal</label>
                <input type="date" id="from" name="from" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label for="to" class="block text-[11px] font-medium text-slate-600">Sampai Tanggal</label>
                <input type="date" id="to" name="to" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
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
                <tbody id="daftar-laporan" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>

            <div id="halaman" class="mt-4 flex items-center justify-between text-xs text-slate-500"></div>
        </div>
    </div>
</x-app-layout>
