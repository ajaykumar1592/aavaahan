<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProcessPayoutRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'amount' => 'required|numeric|min:1',
      'status' => 'required|in:processed,rejected',
      'notes' => 'nullable|string',
    ];
  }
}
