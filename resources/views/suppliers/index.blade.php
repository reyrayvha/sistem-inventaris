<x-app-layout title="Data Supplier">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Supplier</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola pemasok barang masuk</p>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Supplier</h2>

            <form action="{{ url('/suppliers') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input
                        type="text"
                        name="name"
                        placeholder="Nama Supplier"
                        required
                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="phone"
                        placeholder="Kontak / No. HP"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="address"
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
            </form>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Nama Supplier</th>
                        <th class="py-2.5 px-3">Kontak</th>
                        <th class="py-2.5 px-3">Alamat</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($suppliers ?? [] as $supplier)
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $supplier->name }}</td>
                            <td class="py-3 px-3 text-slate-600">{{ $supplier->phone ?? '-' }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $supplier->address ?? '-' }}</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <a href="{{ url('/suppliers/' . $supplier->id . '/edit') }}" class="text-blue-600 hover:underline">✎</a>
                                <form action="{{ url('/suppliers/' . $supplier->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline cursor-pointer">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">PT Sumber Makmur Jaya</td>
                            <td class="py-3 px-3 text-slate-600">081234567890</td>
                            <td class="py-3 px-3 text-slate-500">Jl. Soekarno Hatta No. 12, Bandung</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <span class="text-blue-600">✎</span>
                                <span class="text-rose-600">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">CV Mitra Kertas Nusantara</td>
                            <td class="py-3 px-3 text-slate-600">089876543210</td>
                            <td class="py-3 px-3 text-slate-500">Jl. Cibiru Raya No. 45, Bandung</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <span class="text-blue-600">✎</span>
                                <span class="text-rose-600">🗑</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>