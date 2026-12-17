<x-guest-layout title="Masuk — Sistem Manajemen Inventaris">
    <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-sm border border-slate-200/80">
        <span class="inline-block rounded bg-blue-100 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-blue-700">
            KELOMPOK B3
        </span>

        <h1 class="mt-3 text-xl font-bold text-slate-900">Sistem Manajemen Inventaris</h1>
        <p class="mt-1 text-xs text-slate-500">Masuk menggunakan email dan kata sandi terdaftar</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-slate-700">Email Pengguna</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', 'admin@inventaris.id') }}"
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

        <div class="mt-6 border-t border-slate-100 pt-4 text-[11px] text-slate-500 space-y-1">
            <p class="font-medium text-slate-600">Akun Uji Cepat (Password: password123):</p>
            <p>• Administrator: <span class="text-blue-600">admin@inventaris.id</span></p>
            <p>• Petugas Gudang: <span class="text-blue-600">gudang@inventaris.id</span></p>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleBtn.textContent = isPassword ? 'Sembunyi' : 'Lihat';
            });
        }
    </script>
</x-guest-layout>