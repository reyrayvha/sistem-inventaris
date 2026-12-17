<x-app-layout title="Input Barang Keluar">
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Input Barang Keluar</h1>
            <p class="mt-0.5 text-xs text-slate-500">Dilengkapi validasi anti-stok negatif dan pencatatan riwayat otomatis</p>
        </div>

        <form action="{{ url('/transactions/stock-out') }}" method="POST" class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-700">Pilih Barang</label>
                <select name="item_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    @forelse ($items ?? [] as $item)
                        <option value="{{ $item->id }}">
                            [{{ $item->code }}] {{ $item->name }} — Tersedia: {{ $item->stock }} {{ $item->unit }}
                        </option>
                    @empty
                        <option value="">[BRG-003] Kertas A4 80gsm — Tersedia: 25 rim</option>
                    @endforelse
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Jumlah Keluar</label>
                <input
                    type="number"
                    name="quantity"
                    min="1"
                    value="1"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-slate-500">Maksimal dapat dikeluarkan sesuai stok tersedia.</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Tujuan / Keterangan</label>
                <input
                    type="text"
                    name="notes"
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