<x-app-layout title="Data Supplier" page="suppliers">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Supplier</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola pemasok barang masuk</p>
        </div>

        @admin
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Supplier</h2>

            <form id="form-supplier" method="POST" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input
                        type="text"
                        name="nama_supplier"
                        maxlength="255"
                        placeholder="Nama Supplier"
                        required
                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="kontak"
                        maxlength="255"
                        required
                        placeholder="Kontak / No. HP"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="alamat"
                        maxlength="1000"
                        placeholder="Alamat"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    Simpan Supplier
                </button>
                <button
                    type="button"
                    data-batal
                    hidden
                    class="rounded-lg border border-slate-300 px-5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    Batal
                </button>
            </form>
        </div>
        @endadmin

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Nama Supplier</th>
                        <th class="py-2.5 px-3">Kontak</th>
                        <th class="py-2.5 px-3">Alamat</th>
                        @admin
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        @endadmin
                    </tr>
                </thead>
                <tbody id="daftar-supplier" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
