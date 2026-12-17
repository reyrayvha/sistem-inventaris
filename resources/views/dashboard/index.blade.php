<x-app-layout title="Dashboard Inventaris">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Inventaris</h1>
            <p class="mt-0.5 text-xs text-slate-500">Pemantauan stok terkini dan peringatan batas minimum</p>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Jenis Barang</span>
                    <span class="text-xs text-slate-400">📦</span>
                </div>
                <div class="mt-2 text-2xl font-bold text-slate-900">{{ $totalItems ?? 4 }}</div>
            </div>

            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Supplier</span>
                    <span class="text-xs text-slate-400">🚚</span>
                </div>
                <div class="mt-2 text-2xl font-bold text-slate-900">{{ $totalSuppliers ?? 2 }}</div>
            </div>

            <div class="rounded-xl bg-white p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-slate-500">Total Log Mutasi</span>
                    <span class="text-xs text-slate-400">🕒</span>
                </div>
                <div class="mt-2 text-2xl font-bold text-slate-900">{{ $totalHistories ?? 6 }}</div>
            </div>

            <div class="rounded-xl bg-amber-50/70 p-5 border border-amber-200 shadow-2xs">
                <div class="flex items-start justify-between">
                    <span class="text-xs font-medium text-amber-800">Stok Minimum</span>
                    <span class="text-xs text-amber-600">⚠</span>
                </div>
                <div class="mt-2 text-2xl font-bold text-amber-800">{{ $lowStockCount ?? 2 }} Barang</div>
            </div>
        </div>

        {{-- Peringatan Stok Minimum --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs">
            <h2 class="text-sm font-semibold text-amber-700 flex items-center gap-2">
                <span>⚠</span>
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
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($lowStockItems ?? [] as $item)
                            <tr>
                                <td class="py-3 px-3 text-slate-500">{{ $item->code }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->name }}</td>
                                <td class="py-3 px-3 text-slate-500">{{ $item->category->name ?? '-' }}</td>
                                <td class="py-3 px-3 font-semibold text-rose-600">{{ $item->stock }} {{ $item->unit }}</td>
                                <td class="py-3 px-3 text-slate-500">{{ $item->min_stock }} {{ $item->unit }}</td>
                                <td class="py-3 px-3 text-right">
                                    <a
                                        href="{{ url('/transactions/stock-in?item_id=' . $item->id) }}"
                                        class="inline-block rounded-md bg-slate-900 px-3 py-1.5 text-[11px] font-medium text-white hover:bg-slate-800 transition"
                                    >
                                        + Restock
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 px-3 text-slate-500">BRG-002</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">Keyboard Mechanical</td>
                                <td class="py-3 px-3 text-slate-500">Elektronik</td>
                                <td class="py-3 px-3 font-semibold text-rose-600">0 pcs</td>
                                <td class="py-3 px-3 text-slate-500">5 pcs</td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ url('/transactions/stock-in') }}" class="inline-block rounded-md bg-slate-900 px-3 py-1.5 text-[11px] font-medium text-white hover:bg-slate-800 transition">+ Restock</a>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-3 px-3 text-slate-500">BRG-004</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">Pensil</td>
                                <td class="py-3 px-3 text-slate-500">ATK</td>
                                <td class="py-3 px-3 font-semibold text-rose-600">4 pcs</td>
                                <td class="py-3 px-3 text-slate-500">20 pcs</td>
                                <td class="py-3 px-3 text-right">
                                    <a href="{{ url('/transactions/stock-in') }}" class="inline-block rounded-md bg-slate-900 px-3 py-1.5 text-[11px] font-medium text-white hover:bg-slate-800 transition">+ Restock</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>