<?php

namespace App\Http\Resources;

use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray($request): array
    {
        $canCancel = $this->status === Reservation::STATUS_UPCOMING
            && $this->starts_at->gte(now()->addHours(ReservationService::CANCEL_MIN_HOURS));

        return [
            'id' => $this->id,
            'cafe' => $this->whenLoaded('cafe', fn () => ['id' => $this->cafe->id, 'name' => $this->cafe->name]),
            'cafe_id' => $this->cafe_id,
            'number_of_people' => (int) $this->number_of_people,
            'reservation_date' => $this->reservation_date->toDateString(),
            'reservation_time' => substr((string) $this->reservation_time, 0, 5),
            'status' => $this->status,
            'notes' => $this->notes,
            'can_cancel' => $canCancel,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
