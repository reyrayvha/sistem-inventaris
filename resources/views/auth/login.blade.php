<x-guest-layout title="Masuk — Sistem Manajemen Inventaris" page="login">
    <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm border border-slate-200/80">
        <span class="inline-block rounded bg-blue-100 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-blue-700">
            KELOMPOK B3
        </span>

        <h1 class="mt-3 text-xl font-bold text-slate-900">Sistem Manajemen Inventaris</h1>
        <p class="mt-1 text-xs text-slate-500">Masuk menggunakan email dan kata sandi terdaftar</p>

        <form id="form-login" method="POST" class="mt-6 space-y-4">
            <div>
                <label for="email" class="block text-xs font-medium text-slate-700">Email Pengguna</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="username"
                    required
                    autofocus
                    class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-700">Password</label>
                <div class="relative mt-1.5">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••••••••"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-lg border border-slate-300 py-2 pl-3 pr-16 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-900 focus:outline-none"
                    >
                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-3 flex items-center text-xs text-slate-400 hover:text-slate-700 cursor-pointer"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-slate-900 py-2.5 text-sm font-medium text-white hover:bg-slate-800 transition cursor-pointer"
            >
                Masuk ke Sistem
            </button>
        </form>
    </div>
</x-guest-layout>
