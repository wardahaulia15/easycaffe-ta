<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends ApiController
{
    public function __construct(private PaymentService $payments)
    {
    }

    /**
     * Upload bukti transfer (multipart/form-data): order_id + proof (JPG/PNG, maks 2 MB).
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $order = Order::with('payment')->findOrFail($data['order_id']);
        abort_unless($order->user_id === $request->user()->id, 404);

        $payment = $this->payments->submitProof($order, $request->file('proof'));

        return $this->ok(PaymentResource::make($payment)->resolve(), 'Bukti pembayaran berhasil diupload. Menunggu verifikasi.');
    }
}
