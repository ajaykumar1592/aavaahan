<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'code' => 'BKG-' . str_pad($this->id, 6, '0', STR_PAD_LEFT),
      'start_date' => $this->start_date,
      'end_date' => $this->end_date,
      'status' => $this->status,
      'total_amount' => (float) $this->total_amount,
      'vehicle' => new VehicleResource($this->whenLoaded('vehicle')),
      'driver' => $this->whenLoaded('driver', function () {
        return [
          'id' => $this->driver->id,
          'name' => $this->driver->name,
        ];
      }),
      'renter' => new UserResource($this->whenLoaded('user')), // Only if admin or owner viewing?
      'payment_status' => $this->payments()->exists() ? $this->payments->last()->status : 'pending',
      'created_at' => $this->created_at->toIso8601String(),
    ];
  }
}
