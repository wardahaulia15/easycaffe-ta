<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AccountService
{
    /**
     * Buat akun baru (validasi input dilakukan oleh pemanggil: Web/API).
     *
     * @param  array{name:string,email:string,phone?:?string,password:string}  $data
     */
    public function register(array $data, string $role): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    /**
     * Ubah profil. Mengganti password mewajibkan password saat ini yang benar.
     *
     * @param  array{name:string,phone?:?string,current_password?:?string,password?:?string}  $data
     */
    public function updateProfile(User $user, array $data): User
    {
        $user->name = $data['name'];
        $user->phone = $data['phone'] ?? null;

        if (! empty($data['password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'Password saat ini salah.']);
            }

            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return $user->fresh();
    }
}
