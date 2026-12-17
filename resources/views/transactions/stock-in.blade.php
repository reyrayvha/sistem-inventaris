<x-app-layout title="Input Barang Masuk" page="stock-in">
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Input Barang Masuk</h1>
            <p class="mt-0.5 text-xs text-slate-500">Menambah stok barang dari supplier dan mencatat riwayat otomatis</p>
        </div>

        <form id="form-transaksi" method="POST" class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div>
                <label for="supplier_id" class="block text-xs font-medium text-slate-700">Supplier</label>
                <select id="supplier_id" name="supplier_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"></select>
            </div>

            <div>
                <label for="item_id" class="block text-xs font-medium text-slate-700">Barang</label>
                <select id="item_id" name="item_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"></select>
            </div>

            <div>
                <label for="jumlah" class="block text-xs font-medium text-slate-700">Jumlah Masuk</label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    value="1"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                >
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-medium text-slate-700">Keterangan / No. Surat Jalan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    maxlength="1000"
                    placeholder="Contoh: Pengiriman batch pagi"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-slate-900 py-2.5 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
            >
                Simpan Barang Masuk
            </button>
        </form>
    </div>
</x-app-layout>
