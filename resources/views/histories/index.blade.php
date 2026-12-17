<x-app-layout title="Riwayat Pergerakan Stok" page="histories">
    <div class="max-w-6xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Riwayat Pergerakan Stok</h1>
                <p class="mt-0.5 text-xs text-slate-500">🔒 Catatan audit permanen (tidak dapat diubah maupun dihapus sesuai aturan bisnis)</p>
            </div>

            <select
                id="filter-jenis"
                aria-label="Jenis mutasi"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
            >
                <option value="">Semua Jenis Mutasi</option>
                <option value="MASUK">MASUK</option>
                <option value="KELUAR">KELUAR</option>
                <option value="PENYESUAIAN">PENYESUAIAN</option>
            </select>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Waktu</th>
                        <th class="py-2.5 px-3">Barang</th>
                        <th class="py-2.5 px-3">Jenis</th>
                        <th class="py-2.5 px-3">Perubahan</th>
                        <th class="py-2.5 px-3">Stok Sebelum</th>
                        <th class="py-2.5 px-3">Stok Sesudah</th>
                        <th class="py-2.5 px-3">Petugas</th>
                    </tr>
                </thead>
                <tbody id="daftar-riwayat" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>

            <div id="halaman" class="mt-4 flex items-center justify-between text-xs text-slate-500"></div>
        </div>
    </div>
</x-app-layout>
