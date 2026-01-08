<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'rating' => (int) $this->rating,
      'comment' => $this->comment,
      'reviewer' => new UserResource($this->whenLoaded('user')),
      'date' => $this->created_at->diffForHumans(),
      'reply' => $this->when($this->reply, $this->reply), // Assuming reply is a column or relation
    ];
  }
}
