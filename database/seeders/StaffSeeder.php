<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Menyusun tenant: menetapkan owner tiap cafe, lalu membuat kasir & dapur per cafe.
 * Dijalankan SETELAH CafeSeeder.
 *
 *  Toko Aku Kopi     -> owner@, kasir@,  dapur@
 *  Kopi Kenangan     -> owner2@, kasir2@, dapur2@
 *  Kopi Harum Manis  -> owner2@ (belum ada staf)
 */
class StaffSeeder extends Seeder
{
    public function run()
    {
        $cafe1 = Cafe::where('name', 'Toko Aku Kopi')->first();
        $cafe2 = Cafe::where('name', 'Kopi Kenangan')->first();
        $cafe3 = Cafe::where('name', 'Kopi Harum Manis')->first();

        $owner1 = User::where('email', 'owner@easycaffe.test')->first();
        $owner2 = User::where('email', 'owner2@easycaffe.test')->first();

        if (! $cafe1 || ! $cafe2 || ! $cafe3 || ! $owner1 || ! $owner2) {
            return;
        }

        $cafe1->update(['owner_id' => $owner1->id]);
        $cafe2->update(['owner_id' => $owner2->id]);
        $cafe3->update(['owner_id' => $owner2->id]);

        $staff = [
            ['Kasir Toko Aku Kopi', 'kasir@easycaffe.test', '081200000002', User::ROLE_KASIR, $cafe1->id],
            ['Dapur Toko Aku Kopi', 'dapur@easycaffe.test', '081200000007', User::ROLE_DAPUR, $cafe1->id],
            ['Kasir Kopi Kenangan', 'kasir2@easycaffe.test', '081200000008', User::ROLE_KASIR, $cafe2->id],
            ['Dapur Kopi Kenangan', 'dapur2@easycaffe.test', '081200000009', User::ROLE_DAPUR, $cafe2->id],
        ];

        foreach ($staff as [$name, $email, $phone, $role, $cafeId]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone' => $phone,
                    'role' => $role,
                    'cafe_id' => $cafeId,
                    'is_active' => true,
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
