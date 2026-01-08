<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePricingRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'daily_rate' => 'required|numeric|min:0',
      'discount_percentage' => 'nullable|integer|min:0|max:100',
    ];
  }
}
