<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Promo bersifat per-cafe.
     *  Toko Aku Kopi : DISKON10 (aktif), HEMAT5K (aktif), EXPIRED2025 (kadaluarsa), NONAKTIF (dimatikan owner)
     *  Kopi Kenangan : KENANGAN15 (aktif)  -> tidak boleh bisa dipakai di Toko Aku Kopi
     */
    public function run()
    {
        $cafe1 = Cafe::where('name', 'Toko Aku Kopi')->first();
        $cafe2 = Cafe::where('name', 'Kopi Kenangan')->first();

        if (! $cafe1 || ! $cafe2) {
            return;
        }

        $this->promo($cafe1, 'DISKON10', [
            'name' => 'Diskon 10%',
            'description' => 'Diskon 10% untuk semua pemesanan minimal Rp 30.000',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'min_order_amount' => 30000,
            'start_date' => now()->subDays(7),
            'end_date' => now()->addDays(30),
            'is_active' => true,
        ]);

        $this->promo($cafe1, 'HEMAT5K', [
            'name' => 'Potongan Rp 5.000',
            'description' => 'Potongan langsung Rp 5.000 tanpa minimum belanja',
            'discount_type' => 'fixed',
            'discount_value' => 5000,
            'min_order_amount' => 0,
            'start_date' => now()->subDays(3),
            'end_date' => now()->addDays(14),
            'is_active' => true,
        ]);

        // Kadaluarsa -> test validasi promo invalid
        $this->promo($cafe1, 'EXPIRED2025', [
            'name' => 'Promo Kadaluarsa',
            'description' => 'Promo yang sudah lewat masa berlakunya',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_order_amount' => 0,
            'start_date' => now()->subDays(60),
            'end_date' => now()->subDays(30),
            'is_active' => true,
        ]);

        // Dimatikan owner -> test validasi promo nonaktif
        $this->promo($cafe1, 'NONAKTIF', [
            'name' => 'Promo Dinonaktifkan',
            'description' => 'Promo yang sengaja dimatikan owner',
            'discount_type' => 'fixed',
            'discount_value' => 10000,
            'min_order_amount' => 0,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(10),
            'is_active' => false,
        ]);

        // Promo cafe lain -> test isolasi promo antar cafe
        $this->promo($cafe2, 'KENANGAN15', [
            'name' => 'Diskon Kenangan 15%',
            'description' => 'Diskon 15% khusus Kopi Kenangan',
            'discount_type' => 'percentage',
            'discount_value' => 15,
            'min_order_amount' => 0,
            'start_date' => now()->subDays(1),
            'end_date' => now()->addDays(30),
            'is_active' => true,
        ]);
    }

    private function promo(Cafe $cafe, string $code, array $attributes): void
    {
        Promo::updateOrCreate(['cafe_id' => $cafe->id, 'code' => $code], $attributes);
    }
}
