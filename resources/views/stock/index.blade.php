<x-app-layout title="Pengelolaan Stok">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengelolaan Stok</h1>
            <p class="mt-0.5 text-xs text-slate-500">Pantau posisi stok terkini dan lakukan penyesuaian stok fisik (Stock Opname)</p>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Penyesuaian Stok Aktual</h2>

            <form action="{{ url('/stock/adjust') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <select name="item_id" required class="md:col-span-5 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                        @forelse ($items ?? [] as $item)
                            <option value="{{ $item->id }}">
                                [{{ $item->code }}] {{ $item->name }} (Sistem: {{ $item->stock }})
                            </option>
                        @empty
                            <option value="">[BRG-001] Mouse Wireless Logitech (Sistem: 15)</option>
                        @endforelse
                    </select>
                    <input
                        type="number"
                        name="actual_stock"
                        min="0"
                        value="15"
                        required
                        class="md:col-span-3 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="reason"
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
            <form method="GET" class="max-w-xs">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kode atau nama barang..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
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
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($items ?? [] as $item)
                            @php $isLow = $item->stock <= $item->min_stock; @endphp
                            <tr>
                                <td class="py-3 px-3 text-slate-500">{{ $item->code }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->name }}</td>
                                <td class="py-3 px-3 text-slate-500">{{ $item->category->name ?? '-' }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->stock }} {{ $item->unit }}</td>
                                <td class="py-3 px-3">
                                    <span @class([
                                        'inline-block rounded-full px-2.5 py-0.5 text-[11px] font-medium',
                                        'bg-amber-100 text-amber-800' => $isLow,
                                        'bg-emerald-100 text-emerald-700' => ! $isLow,
                                    ])>
                                        {{ $isLow ? 'Stok Minimum' : 'Aman' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 px-3 text-slate-500">BRG-001</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">Mouse Wireless Logitech</td>
                                <td class="py-3 px-3 text-slate-500">Elektronik</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">15 pcs</td>
                                <td class="py-3 px-3">
                                    <span class="inline-block rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Aman</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="py-3 px-3 text-slate-500">BRG-002</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">Keyboard Mechanical</td>
                                <td class="py-3 px-3 text-slate-500">Elektronik</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">0 pcs</td>
                                <td class="py-3 px-3">
                                    <span class="inline-block rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-medium text-amber-800">Stok Minimum</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>