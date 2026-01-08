<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
  public function authorize()
  {
    $vehicle = $this->route('vehicle');
    return $this->user()->id === $vehicle->user_id || $this->user()->isAdmin();
  }

  public function rules()
  {
    return [
      'title' => 'sometimes|string|max:255',
      'description' => 'sometimes|string',
      'daily_rate' => 'sometimes|numeric|min:0',
      'is_available' => 'sometimes|boolean',
      'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
      'features' => 'nullable|array',
      // other fields usually expected to be static after creation or less frequently changed
    ];
  }
}
