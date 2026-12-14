<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run()
    {
        $customer = User::where('email', 'customer@easycaffe.test')->first();
        $cafe = Cafe::where('name', 'Toko Aku Kopi')->first();

        if (! $customer || ! $cafe) {
            return;
        }

        Reservation::create([
            'user_id' => $customer->id,
            'cafe_id' => $cafe->id,
            'number_of_people' => 4,
            'reservation_date' => now()->addDays(3)->toDateString(),
            'reservation_time' => '18:00:00',
            'status' => 'upcoming',
            'notes' => 'Meja dekat jendela jika tersedia',
        ]);

        Reservation::create([
            'user_id' => $customer->id,
            'cafe_id' => $cafe->id,
            'number_of_people' => 2,
            'reservation_date' => now()->subDays(5)->toDateString(),
            'reservation_time' => '10:00:00',
            'status' => 'completed',
        ]);

        Reservation::create([
            'user_id' => $customer->id,
            'cafe_id' => $cafe->id,
            'number_of_people' => 6,
            'reservation_date' => now()->addDays(1)->toDateString(),
            'reservation_time' => '19:00:00',
            'status' => 'cancelled',
            'notes' => 'Dibatalkan customer karena berhalangan',
        ]);

        // Reservasi di cafe lain (uji isolasi tenant: tidak boleh terlihat oleh kasir Toko Aku Kopi)
        $customer2 = User::where('email', 'customer2@easycaffe.test')->first();
        $cafe2 = Cafe::where('name', 'Kopi Kenangan')->first();

        if ($customer2 && $cafe2) {
            Reservation::create([
                'user_id' => $customer2->id,
                'cafe_id' => $cafe2->id,
                'number_of_people' => 3,
                'reservation_date' => now()->addDays(2)->toDateString(),
                'reservation_time' => '15:00:00',
                'status' => 'upcoming',
                'notes' => 'Reservasi tenant Kopi Kenangan',
            ]);
        }
    }
}
