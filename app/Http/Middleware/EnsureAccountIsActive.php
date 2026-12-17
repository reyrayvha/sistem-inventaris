<?php

namespace App\Http\Middleware;

use App\Exceptions\ApiException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Dicek di setiap request, jadi akun yang dinonaktifkan langsung kehilangan akses.
class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()->is_active) {
            Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
            }

            // Halaman web diarahkan ke login; API mendapat balasan JSON.
            if (! $request->is('api/*')) {
                return redirect()->route('login');
            }

            throw ApiException::akunNonaktif();
        }

        return $next($request);
    }
}
