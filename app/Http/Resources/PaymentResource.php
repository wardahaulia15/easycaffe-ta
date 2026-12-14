<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'method' => $this->method,
            'amount' => (float) $this->amount,
            'status' => $this->status,
            'proof_url' => $this->proof_image ? asset('storage/' . $this->proof_image) : null,
            'verified_at' => $this->verified_at?->toIso8601String(),
        ];
    }
}
