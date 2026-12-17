<x-app-layout title="Input Barang Keluar" page="stock-out">
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Input Barang Keluar</h1>
            <p class="mt-0.5 text-xs text-slate-500">Dilengkapi validasi anti-stok negatif dan pencatatan riwayat otomatis</p>
        </div>

        <form id="form-transaksi" method="POST" class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div>
                <label for="item_id" class="block text-xs font-medium text-slate-700">Pilih Barang</label>
                <select id="item_id" name="item_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"></select>
            </div>

            <div>
                <label for="jumlah" class="block text-xs font-medium text-slate-700">Jumlah Keluar</label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="1"
                    value="1"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-slate-500">Maksimal dapat dikeluarkan sesuai stok tersedia.</p>
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-medium text-slate-700">Tujuan / Keterangan</label>
                <input
                    type="text"
                    id="keterangan"
                    name="keterangan"
                    maxlength="1000"
                    required
                    placeholder="Contoh: Permintaan Divisi Operasional"
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-slate-900 py-2.5 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
            >
                Simpan Barang Keluar
            </button>
        </form>
    </div>
</x-app-layout>
