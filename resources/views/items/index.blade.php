<x-app-layout title="Master Barang & Kategori">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Master Barang & Kategori</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola daftar kategori dan master data barang</p>
        </div>

        {{-- Daftar Kategori --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Daftar Kategori</h2>

            <form action="{{ url('/categories') }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                @csrf
                <input
                    type="text"
                    name="name"
                    placeholder="Nama kategori baru..."
                    required
                    class="md:col-span-4 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
                <input
                    type="text"
                    name="description"
                    placeholder="Deskripsi kategori (opsional)..."
                    class="md:col-span-6 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
                <button
                    type="submit"
                    class="md:col-span-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    + Tambah
                </button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @forelse ($categories ?? [] as $category)
                    <div class="rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 flex items-start justify-between gap-2">
                        <div>
                            <div class="text-xs font-semibold text-slate-900">{{ $category->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $category->description ?? 'Tidak ada deskripsi' }}</div>
                        </div>
                        <form action="{{ url('/categories/' . $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 cursor-pointer" title="Hapus">🗑</button>
                        </form>
                    </div>
                @empty
                    <div class="rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 flex items-start justify-between">
                        <div>
                            <div class="text-xs font-semibold text-slate-900">Elektronik</div>
                            <div class="text-[11px] text-slate-500">Perangkat keras dan aksesoris komputer</div>
                        </div>
                        <span class="text-xs text-rose-500">🗑</span>
                    </div>
                    <div class="rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 flex items-start justify-between">
                        <div>
                            <div class="text-xs font-semibold text-slate-900">ATK</div>
                            <div class="text-[11px] text-slate-500">Alat tulis kantor dan kertas</div>
                        </div>
                        <span class="text-xs text-rose-500">🗑</span>
                    </div>
                    <div class="rounded-lg border border-slate-200/80 bg-slate-50/70 p-3 flex items-start justify-between">
                        <div>
                            <div class="text-xs font-semibold text-slate-900">tes</div>
                            <div class="text-[11px] text-slate-500">Tidak ada deskripsi</div>
                        </div>
                        <span class="text-xs text-rose-500">🗑</span>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Tambah Barang Baru --}}
        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Barang Baru</h2>

            <form action="{{ url('/items') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <input
                        type="text"
                        name="code"
                        placeholder="Kode (mis: BRG-004)"
                        required
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="text"
                        name="name"
                        placeholder="Nama Barang"
                        required
                        class="md:col-span-4 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <select
                        name="category_id"
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                        @forelse ($categories ?? [] as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @empty
                            <option value="">Elektronik</option>
                            <option value="">ATK</option>
                        @endforelse
                    </select>
                    <input
                        type="text"
                        name="unit"
                        value="pcs"
                        placeholder="Satuan"
                        class="md:col-span-2 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none"
                    >
                    <input
                        type="number"
                        name="min_stock"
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
            </form>
        </div>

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
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($items ?? [] as $item)
                        <tr>
                            <td class="py-3 px-3 text-slate-500">{{ $item->code }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->name }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $item->category->name ?? '-' }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->stock }} {{ $item->unit }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $item->min_stock }} {{ $item->unit }}</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <a href="{{ url('/items/' . $item->id . '/edit') }}" class="text-blue-600 hover:underline">✎</a>
                                <form action="{{ url('/items/' . $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline cursor-pointer">🗑</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 px-3 text-slate-500">BRG-001</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">Mouse Wireless Logitech</td>
                            <td class="py-3 px-3 text-slate-500">Elektronik</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">15 pcs</td>
                            <td class="py-3 px-3 text-slate-500">5 pcs</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <span class="text-blue-600">✎</span>
                                <span class="text-rose-600">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 text-slate-500">BRG-002</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">Keyboard Mechanical</td>
                            <td class="py-3 px-3 text-slate-500">Elektronik</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">0 pcs</td>
                            <td class="py-3 px-3 text-slate-500">5 pcs</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <span class="text-blue-600">✎</span>
                                <span class="text-rose-600">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 text-slate-500">BRG-003</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">Kertas A4 80gsm</td>
                            <td class="py-3 px-3 text-slate-500">ATK</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">25 rim</td>
                            <td class="py-3 px-3 text-slate-500">10 rim</td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <span class="text-blue-600">✎</span>
                                <span class="text-rose-600">🗑</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 text-slate-500">BRG-004</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">Pensil</td>
                            <td class="py-3 px-3 text-slate-500">ATK</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">4 pcs</td>
                            <td class="py-3 px-3 text-slate-500">20 pcs</td>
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