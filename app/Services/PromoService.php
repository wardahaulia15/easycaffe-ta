<?php

namespace App\Services;

use App\Models\Cafe;
use App\Models\Promo;
use Illuminate\Validation\ValidationException;

class PromoService
{
    /**
     * Cari promo berdasarkan kode dan pastikan valid dipakai untuk subtotal ini.
     * Melempar ValidationException (otomatis jadi pesan error di Web
     * dan response 422 di API).
     */
    public function validateCode(Cafe $cafe, string $code, float $subtotal): Promo
    {
        $promo = Promo::where('cafe_id', $cafe->id)
            ->where('code', strtoupper(trim($code)))
            ->first();

        if (! $promo) {
            throw ValidationException::withMessages(['promo_code' => 'Kode promo tidak ditemukan untuk cafe ini.']);
        }

        if (! $promo->is_active) {
            throw ValidationException::withMessages(['promo_code' => 'Promo ini sedang tidak aktif.']);
        }

        if (! $promo->isValidToday()) {
            throw ValidationException::withMessages(['promo_code' => 'Promo ini sudah kadaluarsa atau belum berlaku.']);
        }

        if ($subtotal < (float) $promo->min_order_amount) {
            throw ValidationException::withMessages([
                'promo_code' => 'Minimal belanja untuk promo ini Rp ' . number_format((float) $promo->min_order_amount, 0, ',', '.') . '.',
            ]);
        }

        return $promo;
    }

    /**
     * Daftar promo cafe ini yang sedang berlaku (untuk ditampilkan ke customer).
     */
    public function activePromos(Cafe $cafe)
    {
        return Promo::where('cafe_id', $cafe->id)
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->orderBy('code')
            ->get();
    }
}
