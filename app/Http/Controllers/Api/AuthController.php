<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends ApiController
{
    public function __construct(private AccountService $accounts)
    {
    }

    /**
     * Registrasi mobile = registrasi customer.
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $this->accounts->register($data, User::ROLE_CUSTOMER);

        return $this->created([
            'user' => UserResource::make($user)->resolve(),
            'token' => $user->createToken($data['device_name'] ?? 'mobile')->plainTextToken,
        ], 'Registrasi berhasil.');
    }

    /**
     * Aplikasi mobile ini khusus customer. Owner/kasir/dapur memakai Web.
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        // Auth::validate memeriksa kredensial tanpa membuat session (API stateless).
        if (! Auth::validate(['email' => $data['email'], 'password' => $data['password']])) {
            return $this->fail('Email atau password salah.', 401);
        }

        $user = User::where('email', $data['email'])->first();

        if (! $user->is_active) {
            return $this->fail('Akun Anda dinonaktifkan.', 403);
        }

        if (! $user->isCustomer()) {
            return $this->fail("Aplikasi mobile khusus customer. Akun {$user->role} silakan memakai versi web.", 403);
        }

        return $this->ok([
            'user' => UserResource::make($user)->resolve(),
            'token' => $user->createToken($data['device_name'] ?? 'mobile')->plainTextToken,
        ], 'Login berhasil.');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->ok(null, 'Logout berhasil.');
    }
}
