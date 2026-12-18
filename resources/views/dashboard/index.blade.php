<x-app-layout title="Dashboard Inventaris" page="dashboard">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Inventaris</h1>
            <p class="mt-0.5 text-xs text-slate-500">Pemantauan stok terkini dan peringatan batas minimum</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Jenis Barang</span>
                </div>
                <div id="total-barang" class="mt-2 text-2xl font-bold text-slate-900">-</div>
            </div>

            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Supplier</span>
                </div>
                <div id="total-supplier" class="mt-2 text-2xl font-bold text-slate-900">-</div>
            </div>

            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Log Mutasi</span>
                </div>
                <div id="total-riwayat" class="mt-2 text-2xl font-bold text-slate-900">-</div>
            </div>

            <div class="rounded-xl bg-amber-50/70 p-5 border border-amber-200 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-amber-800">Stok Minimum</span>
                </div>
                <div id="total-minimum" class="mt-2 text-2xl font-bold text-amber-800">-</div>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs">
            <h2 class="text-sm font-semibold text-amber-700 flex items-center gap-2">
                <span>Peringatan Stok Minimum</span>
            </h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                            <th class="py-2.5 px-3">Kode</th>
                            <th class="py-2.5 px-3">Nama Barang</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3">Stok Saat Ini</th>
                            <th class="py-2.5 px-3">Batas Minimum</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="daftar-minimum" class="divide-y divide-slate-100 text-xs"></tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>