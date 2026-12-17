<x-app-layout title="Pengelolaan Stok" page="stock">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengelolaan Stok</h1>
            <p class="mt-0.5 text-xs text-slate-500">Pantau posisi stok terkini dan lakukan penyesuaian stok fisik (Stock Opname)</p>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Penyesuaian Stok Aktual</h2>

            <form id="form-penyesuaian" method="POST" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <select name="item_id" aria-label="Barang" required class="md:col-span-5 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"></select>
                    <input
                        type="number"
                        name="stok_aktual"
                        min="0"
                        placeholder="Stok fisik aktual"
                        required
                        class="md:col-span-3 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="keterangan"
                        maxlength="1000"
                        placeholder="Alasan penyesuaian (wajib)"
                        required
                        class="md:col-span-4 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    Simpan Penyesuaian Stok
                </button>
            </form>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <form id="filter-stok" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input
                    type="text"
                    name="search"
                    aria-label="Cari barang"
                    placeholder="Cari kode atau nama barang..."
                    class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
                <select name="category_id" aria-label="Kategori" class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <option value="">Semua kategori</option>
                </select>
                <select name="status" aria-label="Status stok" class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <option value="">Semua status</option>
                    <option value="AMAN">Aman</option>
                    <option value="MINIMUM">Stok Minimum</option>
                </select>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                            <th class="py-2.5 px-3">Kode</th>
                            <th class="py-2.5 px-3">Nama Barang</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3">Stok Terkini</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody id="daftar-stok" class="divide-y divide-slate-100 text-xs"></tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
