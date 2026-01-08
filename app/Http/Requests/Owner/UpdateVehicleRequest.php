<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleRequest extends FormRequest
{
  public function authorize(): bool
  {
    // Add check if user owns vehicle if needed, but usually handled in controller/middleware
    return true;
  }

  public function rules(): array
  {
    return [
      'title' => 'sometimes|string|max:255',
      'description' => 'sometimes|string',
      'brand' => 'sometimes|string|max:100',
      'model' => 'sometimes|string|max:100',
      'year' => 'sometimes|integer|min:1900|max:' . (date('Y') + 1),
      'daily_rate' => 'sometimes|numeric|min:0',
      'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
      'seats' => 'sometimes|integer|min:1',
    ];
  }
}
