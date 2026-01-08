<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
{
  public function toArray($request)
  {
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => (int) $this->year,
            'type' => $this->type,
            'fuel_type' => $this->fuel_type,
            'transmission' => $this->transmission,
            'seats' => (int) $this->seats,
            'daily_rate' => (float) $this->daily_rate,
            'images' => is_string($this->images) ? json_decode($this->images) : $this->images,
            'features' => is_string($this->features) ? json_decode($this->features) : $this->features,
            'is_available' => (bool) $this->is_available,
            'location' => $this->city, // Mapping city to location
            'owner' => new UserResource($this->whenLoaded('owner')),
            'rating' => $this->whenNotNull($this->reviews_avg_rating ?? null),
            'reviews_count' => $this->whenNotNull($this->reviews_count ?? null),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
  }
}
