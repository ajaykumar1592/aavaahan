<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'transaction_id' => $this->transaction_id,
      'amount' => (float) $this->amount,
      'status' => $this->status,
      'method' => $this->payment_method,
      'date' => $this->created_at->toIso8601String(),
      'booking_id' => $this->booking_id,
    ];
  }
}
