<x-app-layout title="Pengelola User">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengelola User</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola akun Administrator dan Petugas Gudang</p>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Pengguna Baru</h2>

            <form action="{{ url('/users') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <input type="text" name="name" placeholder="Nama Lengkap" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <input type="email" name="email" placeholder="Email Login" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <input type="password" name="password" placeholder="Password (min. 6 karakter)" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                        <option value="petugas">Petugas Gudang</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer">
                    + Tambah User
                </button>
            </form>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-[11px] font-semibold text-slate-500 border-b border-slate-200/70">
                        <th class="py-2.5 px-3">Nama</th>
                        <th class="py-2.5 px-3">Email</th>
                        <th class="py-2.5 px-3">Role</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($users ?? [] as $user)
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $user->name }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $user->email }}</td>
                            <td class="py-3 px-3">
                                <span @class([
                                    'inline-block rounded-full px-2.5 py-0.5 text-[11px] font-medium',
                                    'bg-purple-100 text-purple-700' => $user->role === 'admin',
                                    'bg-blue-100 text-blue-700' => $user->role !== 'admin',
                                ])>
                                    {{ $user->role === 'admin' ? 'Administrator' : 'Petugas Gudang' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right space-x-2">
                                <a href="{{ url('/users/' . $user->id . '/edit') }}" class="text-blue-600 hover:underline">✎</a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ url('/users/' . $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline cursor-pointer">🗑</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">Administrator Utama</td>
                            <td class="py-3 px-3 text-slate-500">admin@inventaris.id</td>
                            <td class="py-3 px-3">
                                <span class="inline-block rounded-full bg-purple-100 px-2.5 py-0.5 text-[11px] font-medium text-purple-700">Administrator</span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <span class="text-blue-600">✎</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 px-3 font-semibold text-slate-900">Budi Petugas Gudang</td>
                            <td class="py-3 px-3 text-slate-500">gudang@inventaris.id</td>
                            <td class="py-3 px-3">
                                <span class="inline-block rounded-full bg-blue-100 px-2.5 py-0.5 text-[11px] font-medium text-blue-700">Petugas Gudang</span>
                            </td>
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