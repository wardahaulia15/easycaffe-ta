<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PromoResource;
use App\Models\Cafe;
use App\Services\PromoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoController extends ApiController
{
    public function __construct(private PromoService $promos)
    {
    }

    /**
     * Promo yang sedang berlaku untuk satu cafe.
     */
    public function index(Cafe $cafe): JsonResponse
    {
        return $this->ok(PromoResource::collection($this->promos->activePromos($cafe))->resolve());
    }

    /**
     * Cek kode promo untuk pratinjau keranjang di aplikasi.
     * Aturan sama persis dengan saat order dibuat (PromoService).
     */
    public function validateCode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cafe_id' => ['required', 'integer', 'exists:cafes,id'],
            'code' => ['required', 'string', 'max:50'],
            'subtotal' => ['required', 'numeric', 'min:0'],
        ]);

        $cafe = Cafe::findOrFail($data['cafe_id']);
        $promo = $this->promos->validateCode($cafe, $data['code'], (float) $data['subtotal']);
        $discount = $promo->calculateDiscount((float) $data['subtotal']);

        return $this->ok([
            'promo' => PromoResource::make($promo)->resolve(),
            'discount_amount' => $discount,
            'total_after_discount' => max((float) $data['subtotal'] - $discount, 0),
        ], 'Kode promo valid.');
    }
}
