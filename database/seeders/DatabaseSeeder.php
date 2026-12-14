<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,        // akun global: 2 owner, 2 customer
            CafeSeeder::class,        // cafe + kategori per-cafe + menu
            StaffSeeder::class,       // tetapkan owner cafe + kasir & dapur per cafe (butuh Cafe & User)
            PromoSeeder::class,       // promo per-cafe: aktif/kadaluarsa/nonaktif
            OrderSeeder::class,       // order contoh (butuh User, Cafe, Promo)
            ReservationSeeder::class, // reservasi contoh
            ReviewSeeder::class,      // review contoh
        ]);
    }
}
