<x-app-layout title="Input Barang Masuk">
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Input Barang Masuk</h1>
            <p class="mt-0.5 text-xs text-slate-500">Menambah stok barang dari supplier dan mencatat riwayat otomatis</p>
        </div>

        <form action="{{ url('/transactions/stock-in') }}" method="POST" class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-700">Supplier</label>
                <select name="supplier_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    @forelse ($suppliers ?? [] as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @empty
                        <option value="">CV Mitra Kertas Nusantara</option>
                        <option value="">PT Sumber Makmur Jaya</option>
                    @endforelse
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Barang</label>
                <select name="item_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    @forelse ($items ?? [] as $item)
                        <option value="{{ $item->id }}" @selected(request('item_id') == $item->id)>
                            [{{ $item->code }}] {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unit }})
                        </option>
                    @empty
                        <option value="">[BRG-003] Kertas A4 80gsm (Stok: 25 rim)</option>
                    @endforelse
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Jumlah Masuk</label>
                <input
                    type="number"
                    name="quantity"
                    min="1"
                    value="1"
                    required
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-700">Keterangan / No. Surat Jalan</label>
                <input
                    type="text"
                    name="notes"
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