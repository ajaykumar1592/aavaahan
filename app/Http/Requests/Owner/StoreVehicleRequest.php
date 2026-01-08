<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'title' => 'required|string|max:255',
      'description' => 'required|string',
      'brand' => 'required|string|max:100',
      'model' => 'required|string|max:100',
      'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
      'daily_rate' => 'required|numeric|min:0',
      'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
      'seats' => 'required|integer|min:1',
      'fuel_type' => 'required|string',
      'transmission' => 'required|string',
    ];
  }
}
