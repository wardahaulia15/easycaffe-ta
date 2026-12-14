<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UserResource;
use App\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends ApiController
{
    public function __construct(private AccountService $accounts)
    {
    }

    public function show(Request $request): JsonResponse
    {
        return $this->ok(UserResource::make($request->user())->resolve());
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user = $this->accounts->updateProfile($request->user(), $data);

        return $this->ok(UserResource::make($user)->resolve(), 'Profil berhasil diperbarui.');
    }
}
