<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $customer = User::where('email', 'customer@easycaffe.test')->first();
        $customer2 = User::where('email', 'customer2@easycaffe.test')->first();
        $cafe = Cafe::where('name', 'Toko Aku Kopi')->first();

        if (! $customer || ! $cafe) {
            return;
        }

        Review::create([
            'cafe_id' => $cafe->id,
            'user_id' => $customer->id,
            'rating' => 4.5,
            'comment' => 'Kopinya enak, tempatnya nyaman untuk kerja.',
        ]);

        if ($customer2) {
            Review::create([
                'cafe_id' => $cafe->id,
                'user_id' => $customer2->id,
                'rating' => 4.0,
                'comment' => 'Pelayanan ramah, harga cukup terjangkau.',
            ]);
        }
    }
}
