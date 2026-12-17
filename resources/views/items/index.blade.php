<x-app-layout title="Master Barang & Kategori" page="items">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Master Barang & Kategori</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola daftar kategori dan master data barang</p>
        </div>

        {{-- Daftar Kategori --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Daftar Kategori</h2>

            @admin
            <form id="form-kategori" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <input
                    type="text"
                    name="nama_kategori"
                    maxlength="100"
                    placeholder="Nama kategori baru..."
                    required
                    class="md:col-span-4 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
                <input
                    type="text"
                    name="deskripsi"
                    placeholder="Deskripsi kategori (opsional)..."
                    class="md:col-span-5 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
                <button
                    type="submit"
                    class="md:col-span-2 rounded-lg bg-slate-900 px-2 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    + Tambah
                </button>
                <button
                    type="button"
                    data-batal
                    hidden
                    class="md:col-span-1 rounded-lg border border-slate-300 px-2 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 transition cursor-pointer"
                >
                    Batal
                </button>
            </form>
            @endadmin

            <div id="daftar-kategori" class="grid grid-cols-1 sm:grid-cols-3 gap-3"></div>
        </div>

        @admin
        {{-- Tambah Barang Baru --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Barang Baru</h2>

            <form id="form-barang" method="POST" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <input
                        type="text"
                        name="kode_barang"
                        maxlength="100"
                        placeholder="Kode (mis: BRG-004)"
                        required
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="nama_barang"
                        maxlength="255"
                        placeholder="Nama Barang"
                        required
                        class="md:col-span-4 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <select
                        name="category_id"
                        aria-label="Kategori"
                        required
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    ></select>
                    <input
                        type="text"
                        name="satuan"
                        maxlength="50"
                        required
                        value="pcs"
                        placeholder="Satuan"
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="number"
                        name="stok_minimum"
                        aria-label="Stok minimum"
                        title="Stok minimum"
                        required
                        value="5"
                        min="0"
                        placeholder="Stok Min"
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="rounded-lg bg-slate-900 px-5 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    Simpan Barang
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

        {{-- Tabel Barang --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Kode</th>
                        <th class="py-2.5 px-3">Nama Barang</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3">Stok Saat Ini</th>
                        <th class="py-2.5 px-3">Stok Min</th>
                        @admin
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        @endadmin
                    </tr>
                </thead>
                <tbody id="daftar-barang" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>
        </div>
    </div>
</x-app-layout>
