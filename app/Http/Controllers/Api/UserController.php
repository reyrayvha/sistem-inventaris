<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserStatusRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $users = User::query()->orderBy('id')->get();

        return UserResource::collection($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'is_active' => true,
        ]);

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    public function updateStatus(UpdateUserStatusRequest $request, int $id): UserResource
    {
        $user = User::findOrFail($id);
        $isActive = (bool) $request->validated('is_active');

        if (! $isActive && $request->user()?->id === $user->id) {
            throw new ApiException(
                409,
                'CANNOT_DEACTIVATE_SELF',
                'Tidak dapat menonaktifkan akun sendiri.'
            );
        }

        $user->update([
            'is_active' => $isActive,
        ]);

        return new UserResource($user->fresh());
    }

    public function resetPassword(ResetPasswordRequest $request, User $user): UserResource
    {
        DB::transaction(function () use ($request, $user) {
            // Model User otomatis meng-hash password.
            $user->update(['password' => $request->validated('password')]);

            // Keluarkan user dari semua perangkat yang masih login.
            DB::table('sessions')->where('user_id', $user->id)->delete();
        });

        return new UserResource($user);
    }
}
