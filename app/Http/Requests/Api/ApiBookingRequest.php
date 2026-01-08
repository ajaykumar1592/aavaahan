<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ApiBookingRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'vehicle_id' => 'required|exists:vehicles,id',
      'start_date' => 'required|date|after:now',
      'end_date' => 'required|date|after:start_date',
    ];
  }
}
