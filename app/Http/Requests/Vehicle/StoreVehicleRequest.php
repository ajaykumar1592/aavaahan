<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
  public function authorize()
  {
    return $this->user()->isOwner();
  }

  public function rules()
  {
    return [
      'title' => 'required|string|max:255',
      'description' => 'required|string',
      'brand' => 'required|string|max:50',
      'model' => 'required|string|max:50',
      'year' => 'required|integer|min:2000|max:' . (date('Y') + 1),
      'daily_rate' => 'required|numeric|min:0',
      'type' => 'required|string|in:SUV,Sedan,Hatchback,Luxury,Van',
      'fuel_type' => 'required|string|in:Petrol,Diesel,Electric,Hybrid',
      'transmission' => 'required|string|in:Manual,Automatic',
      'seats' => 'required|integer|min:1|max:50',
      'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
      'features' => 'nullable|array',
      'city' => 'required|string|max:100', // Assuming we have city field or location logic
    ];
  }
}
