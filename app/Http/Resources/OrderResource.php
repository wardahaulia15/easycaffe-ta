<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status,
            'cafe' => $this->whenLoaded('cafe', fn () => ['id' => $this->cafe->id, 'name' => $this->cafe->name]),
            'cafe_id' => $this->cafe_id,
            'subtotal' => (float) $this->subtotal,
            'discount_amount' => (float) $this->discount_amount,
            'total_price' => (float) $this->total_price,
            'notes' => $this->notes,
            'promo' => $this->whenLoaded('promo', fn () => $this->promo
                ? ['code' => $this->promo->code, 'name' => $this->promo->name]
                : null),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'menu_item_id' => $item->menu_item_id,
                'name' => $item->menu_item_name,
                'price' => (float) $item->price,
                'quantity' => (int) $item->quantity,
                'subtotal' => (float) $item->subtotal,
            ])->all()),
            'payment' => $this->whenLoaded('payment', fn () => $this->payment
                ? PaymentResource::make($this->payment)->resolve()
                : null),
            'history' => $this->whenLoaded('statusHistories', fn () => $this->statusHistories->map(fn ($h) => [
                'status' => $h->to_status,
                'note' => $h->note,
                'by' => $h->user?->role,
                'at' => $h->created_at?->toIso8601String(),
            ])->all()),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
