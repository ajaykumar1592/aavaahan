<?php

namespace App\Http\Requests\Renter;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'rating' => 'required|integer|min:1|max:5',
      'comment' => 'nullable|string|max:1000',
      'reviewable_id' => 'required|integer',
      'reviewable_type' => 'required|string|in:vehicle,driver',
    ];
  }
}
