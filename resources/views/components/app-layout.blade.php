@props(['title' => 'Sistem Inventaris', 'page' => null])

@php
    $menus = [
        ['label' => 'Dashboard & Peringatan', 'route' => '/dashboard', 'match' => 'dashboard*'],
        ['label' => 'Barang & Kategori', 'route' => '/items', 'match' => 'items*'],
        ['label' => 'Supplier', 'route' => '/suppliers', 'match' => 'suppliers*'],
        ['label' => 'Barang Masuk', 'route' => '/transactions/stock-in', 'match' => 'transactions/stock-in*'],
        ['label' => 'Barang Keluar', 'route' => '/transactions/stock-out', 'match' => 'transactions/stock-out*'],
        ['label' => 'Pengelolaan Stok', 'route' => '/stock', 'match' => 'stock*'],
        ['label' => 'Riwayat Pergerakan', 'route' => '/histories', 'match' => 'histories*'],
        ['label' => 'Laporan', 'route' => '/reports', 'match' => 'reports*'],
    ];

    $admin = auth()->user()->role === \App\Enums\Role::Admin;

    if ($admin) {
        $menus[] = ['label' => 'Pengelola User', 'route' => '/users', 'match' => 'users*'];
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased" data-page="{{ $page }}" @if ($admin) data-admin @endif>
    <div class="relative min-h-screen md:flex">
        {{-- Overlay gelap saat sidebar terbuka di mobile --}}
        <div
            id="sidebar-backdrop"
            class="fixed inset-0 z-30 hidden bg-slate-900/50 transition-opacity md:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar --}}
        <aside
            id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-60 max-w-[80vw] -translate-x-full flex-col justify-between border-r border-slate-200/80 bg-white transition-transform duration-200 ease-out md:static md:w-60 md:shrink-0 md:translate-x-0"
        >
            <div>
                <div class="flex items-center justify-between px-5 pt-5 pb-4">
                    <div>
                        <span class="inline-block rounded bg-blue-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-blue-700">
                            KELOMPOK B3
                        </span>
                        <div class="mt-2 text-base font-bold text-slate-900">Sistem Inventaris</div>
                    </div>

                    <button
                        type="button"
                        id="sidebar-close"
                        aria-label="Tutup menu navigasi"
                        class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-800 md:hidden"
                    >
                        ✕
                    </button>
                </div>

                <nav class="space-y-1 px-3">
                    @foreach ($menus as $menu)
                        @php $isActive = request()->is($menu['match']); @endphp
                        <a
                            href="{{ url($menu['route']) }}"
                            @class([
                                'flex items-center rounded-lg px-3 py-2 text-xs font-medium transition',
                                'bg-slate-900 text-white' => $isActive,
                                'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isActive,
                            ])
                        >
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- Info User & Logout --}}
            <div class="border-t border-slate-200/70 p-4">
                <div class="text-xs font-semibold text-slate-800">
                    {{ auth()->user()->nama }}
                </div>
                <div class="text-[11px] text-slate-400">
                    Role: {{ $admin ? 'Administrator' : 'Petugas Gudang' }}
                </div>

                <button
                    type="button"
                    id="logout"
                    class="mt-3 cursor-pointer text-xs font-medium text-rose-600 transition hover:text-rose-700"
                >
                    Keluar
                </button>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar Mobile (hanya muncul di < md / 375px) --}}
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200/80 bg-white px-4 py-3 md:hidden">
                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        id="sidebar-open"
                        aria-label="Buka menu navigasi"
                        aria-controls="sidebar"
                        aria-expanded="false"
                        class="rounded-lg border border-slate-200 p-2 text-slate-700 hover:bg-slate-100"
                    >
                        ☰
                    </button>
                    <span class="text-sm font-bold text-slate-900">Sistem Inventaris</span>
                </div>
                <span class="rounded bg-blue-100 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                    KELOMPOK B3
                </span>
            </header>

            <main class="min-w-0 flex-1 overflow-x-hidden p-4 sm:p-6 md:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Notifikasi berhasil/gagal, diisi oleh resources/js/ui.js --}}
    <div id="pesan" role="status" aria-live="polite" class="fixed right-4 top-4 z-50 max-w-sm space-y-2 sm:right-6 sm:top-6"></div>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const openBtn = document.getElementById('sidebar-open');
            const closeBtn = document.getElementById('sidebar-close');

            if (!sidebar || !backdrop || !openBtn) return;

            const setOpen = (isOpen) => {
                sidebar.classList.toggle('-translate-x-full', !isOpen);
                backdrop.classList.toggle('hidden', !isOpen);
                openBtn.setAttribute('aria-expanded', String(isOpen));
                document.body.classList.toggle('overflow-hidden', isOpen);
            };

            openBtn.addEventListener('click', () => setOpen(true));
            closeBtn?.addEventListener('click', () => setOpen(false));
            backdrop.addEventListener('click', () => setOpen(false));

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setOpen(false);
                    document.body.classList.remove('overflow-hidden');
                }
            });
        })();
    </script>
</body>
</html>