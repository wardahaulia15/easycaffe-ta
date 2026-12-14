<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CafeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'gallery' => $this->gallery ?? [],
            'opening_hours' => $this->opening_hours,
            // tersedia jika query memakai withAvg('reviews','rating') / withCount('reviews')
            'rating' => $this->when(isset($this->reviews_avg_rating) || isset($this->reviews_count),
                fn () => $this->reviews_avg_rating !== null ? round((float) $this->reviews_avg_rating, 1) : null),
            'reviews_count' => $this->when(isset($this->reviews_count), fn () => (int) $this->reviews_count),
        ];
    }
}
