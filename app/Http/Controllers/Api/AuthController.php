<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request): UserResource
    {
        $guard = Auth::guard('web');

        // Pesan sengaja sama untuk email salah dan password salah.
        if (! $guard->attempt($request->validated())) {
            throw new ApiException(422, 'INVALID_CREDENTIALS', 'Email atau password salah.');
        }

        if (! $guard->user()->is_active) {
            $guard->logout();

            throw ApiException::akunNonaktif();
        }

        // ID session baru setelah login, untuk mencegah session fixation.
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return new UserResource($guard->user());
    }

    public function logout(Request $request): Response
    {
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->noContent();
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
