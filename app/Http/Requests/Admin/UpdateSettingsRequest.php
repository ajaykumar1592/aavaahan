<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'site_name' => 'required|string|max:255',
      'admin_email' => 'required|email',
      'currency' => 'required|string|size:3',
      'commission_rate' => 'required|numeric|min:0|max:100',
    ];
  }
}
