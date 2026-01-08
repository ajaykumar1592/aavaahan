<?php

namespace App\Http\Requests\Common;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'type' => 'required|string|in:bug,abuse,suggestion',
      'title' => 'required|string|max:255',
      'description' => 'required|string|min:20',
      'attachment' => 'nullable|file|max:5120',
    ];
  }
}
