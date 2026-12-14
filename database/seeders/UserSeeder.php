<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun global untuk testing (owner, customer). Kasir & dapur dibuat di StaffSeeder karena terikat ke cafe. Password sengaja dibuat sederhana &
     * seragam ('password') karena ini murni data development/testing,
     * bukan data pribadi sungguhan. JANGAN dipakai di environment produksi.
     */
    public function run()
    {
        $accounts = [
            [
                'name' => 'Owner Toko Aku Kopi',
                'email' => 'owner@easycaffe.test',
                'phone' => '081200000003',
                'role' => User::ROLE_OWNER,
            ],
            [
                'name' => 'Owner Kopi Kenangan & Harum Manis',
                'email' => 'owner2@easycaffe.test',
                'phone' => '081200000006',
                'role' => User::ROLE_OWNER,
            ],
            [
                'name' => 'Customer Demo',
                'email' => 'customer@easycaffe.test',
                'phone' => '081200000004',
                'role' => User::ROLE_CUSTOMER,
            ],
            [
                'name' => 'Customer Kedua',
                'email' => 'customer2@easycaffe.test',
                'phone' => '081200000005',
                'role' => User::ROLE_CUSTOMER,
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'role' => $account['role'],
                    'is_active' => true,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
