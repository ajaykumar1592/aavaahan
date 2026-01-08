<?php

namespace App\Http\Requests\Renter;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUploadRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'document_type' => 'required|string|in:license,id_proof,address_proof',
      'file' => 'required|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
    ];
  }
}
