<?php

namespace App\Providers;

use App\Enums\Role;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // @admin ... @endadmin di Blade: bagian yang hanya tampil untuk Admin.
        // Ini hanya merapikan tampilan; pengaman sebenarnya middleware 'admin' di route.
        Blade::if('admin', fn () => auth()->user()?->role === Role::Admin);

        // Maksimal 5 percobaan login per menit untuk satu email dari satu alamat IP.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(mb_strtolower($request->string('email')).'|'.$request->ip()));

        // Batas umum: 120 request per menit per akun, atau per IP jika belum login.
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(120)
            ->by($request->user()?->id ?: $request->ip()));
    }
}
