<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
  public function toArray($request)
  {
    return [
      'id' => $this->id,
      'name' => $this->name,
      'email' => $this->email,
      'phone' => $this->phone, // Consider hiding if sensitive and public profile
      'roles' => $this->roles->pluck('name'),
      'avatar_url' => $this->avatar_url, // Assuming accessor
      'is_verified' => !is_null($this->email_verified_at),
      'created_at' => $this->created_at->toIso8601String(),
    ];
  }
}
