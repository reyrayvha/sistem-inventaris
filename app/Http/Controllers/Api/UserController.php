<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserStatusRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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
}
