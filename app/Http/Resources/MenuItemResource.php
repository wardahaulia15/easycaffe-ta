<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'cafe_id' => $this->cafe_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => (float) $this->price,
            'image_url' => $this->image_url,
            'category' => $this->whenLoaded('category', fn () => $this->category ? CategoryResource::make($this->category)->resolve() : null),
            'is_recommended' => (bool) $this->is_recommended,
            'is_available' => (bool) $this->is_available,
        ];
    }
}
