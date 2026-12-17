<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    @yield('content')
</body>
</html>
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
        ['label' => 'Pengelola User', 'route' => '/users', 'match' => 'users*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Inventaris' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-60 shrink-0 bg-white border-r border-slate-200/80 flex flex-col justify-between">
            <div>
                <div class="px-5 pt-5 pb-4">
                    <span class="inline-block rounded bg-blue-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-blue-700">
                        KELOMPOK B3
                    </span>
                    <div class="mt-2 text-base font-bold text-slate-900">Sistem Inventaris</div>
                </div>

                <nav class="px-3 space-y-1">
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
                    {{ auth()->user()->name ?? 'Administrator Utama' }}
                </div>
                <div class="text-[11px] text-slate-400">
                    Role: {{ auth()->user()->role ?? 'Administrator' }}
                </div>

                <form action="{{ url('/logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button
                        type="submit"
                        class="flex items-center gap-1.5 text-xs font-medium text-rose-600 hover:text-rose-700 transition cursor-pointer"
                    >
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 p-8 overflow-x-auto">
            {{ $slot }}
        </main>
    </div>
</body>
</html>