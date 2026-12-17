<x-app-layout title="Riwayat Pergerakan Stok">
    <div class="max-w-6xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Riwayat Pergerakan Stok</h1>
                <p class="mt-0.5 text-xs text-slate-500">🔒 Catatan audit permanen (tidak dapat diubah maupun dihapus sesuai aturan bisnis)</p>
            </div>

            <form method="GET">
                <select
                    name="type"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                >
                    <option value="">Semua Jenis Mutasi</option>
                    <option value="in" @selected(request('type') === 'in')>MASUK</option>
                    <option value="out" @selected(request('type') === 'out')>KELUAR</option>
                </select>
            </form>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Waktu</th>
                        <th class="py-2.5 px-3">Barang</th>
                        <th class="py-2.5 px-3">Jenis</th>
                        <th class="py-2.5 px-3">Perubahan</th>
                        <th class="py-2.5 px-3">Stok Sebelum</th>
                        <th class="py-2.5 px-3">Stok Sesudah</th>
                        <th class="py-2.5 px-3">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($histories ?? [] as $history)
                        @php $isIn = $history->type === 'in'; @endphp
                        <tr>
                            <td class="py-3 px-3 text-slate-500">{{ $history->created_at->format('j/n/Y, H.i.s') }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[{{ $history->item->code }}] {{ $history->item->name }}</td>
                            <td class="py-3 px-3">
                                <span @class([
                                    'inline-block rounded px-2 py-0.5 text-[10px] font-semibold uppercase',
                                    'bg-emerald-100 text-emerald-700' => $isIn,
                                    'bg-rose-100 text-rose-700' => ! $isIn,
                                ])>
                                    {{ $isIn ? 'MASUK' : 'KELUAR' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-900">
                                {{ $isIn ? '+' : '-' }}{{ $history->quantity }} {{ $history->item->unit }}
                            </td>
                            <td class="py-3 px-3 text-slate-500">{{ $history->stock_before }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $history->stock_after }}</td>
                            <td class="py-3 px-3 text-slate-600">{{ $history->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 px-3 text-slate-500">3/12/2026, 23.23.01</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[BRG-004] Pensil</td>
                            <td class="py-3 px-3">
                                <span class="inline-block rounded bg-rose-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-rose-700">KELUAR</span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-900">-30 pcs</td>
                            <td class="py-3 px-3 text-slate-500">34</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">4</td>
                            <td class="py-3 px-3 text-slate-600">Administrator Utama</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 text-slate-500">3/12/2026, 23.22.33</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">[BRG-004] Pensil</td>
                            <td class="py-3 px-3">
                                <span class="inline-block rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-emerald-700">MASUK</span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-900">+20 pcs</td>
                            <td class="py-3 px-3 text-slate-500">14</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">34</td>
                            <td class="py-3 px-3 text-slate-600">Administrator Utama</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>