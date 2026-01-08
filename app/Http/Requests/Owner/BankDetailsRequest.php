<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class BankDetailsRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'bank_name' => 'required|string|max:255',
      'account_number' => 'required|string|max:50',
      'ifsc_code' => 'required|string|max:20',
      'account_holder_name' => 'required|string|max:255',
    ];
  }
}
