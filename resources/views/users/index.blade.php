<x-app-layout title="Pengelola User" page="users">
    <div class="max-w-6xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengelola User</h1>
            <p class="mt-0.5 text-xs text-slate-500">Kelola akun Administrator dan Petugas Gudang</p>
        </div>

        <div class="rounded-xl bg-white p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">Tambah Pengguna Baru</h2>

            <form id="form-user" method="POST" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <input type="text" name="nama" maxlength="255" placeholder="Nama Lengkap" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <input type="email" name="email" maxlength="255" autocomplete="off" placeholder="Email Login" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <input type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Password (min. 8 karakter)" required class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
                    <select name="role" aria-label="Role" class="rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                        <option value="PETUGAS">Petugas Gudang</option>
                        <option value="ADMIN">Administrator</option>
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
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="daftar-user" data-saya="{{ auth()->id() }}" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>
        </div>
    </div>

    <dialog id="dialog-password" class="m-auto w-full max-w-sm rounded-xl border border-slate-200 bg-white p-6 shadow-lg backdrop:bg-slate-900/40">
        <form id="form-password" method="POST" class="space-y-3">
            <h2 class="text-sm font-semibold text-slate-900">Reset Password</h2>
            <p class="text-xs text-slate-500">
                Password baru untuk <span id="nama-reset" class="font-semibold text-slate-900"></span>. Akun ini akan keluar dari semua perangkat.
            </p>
            <input type="password" name="password" minlength="8" autocomplete="new-password" aria-label="Password baru" placeholder="Password baru (min. 8 karakter)" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
            <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" aria-label="Ulangi password baru" placeholder="Ulangi password baru" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none">
            <div class="flex justify-end gap-2">
                <button type="button" data-batal class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 transition cursor-pointer">Batal</button>
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-medium text-white hover:bg-slate-800 transition cursor-pointer">Simpan Password</button>
            </div>
        </form>
    </dialog>
</x-app-layout>
