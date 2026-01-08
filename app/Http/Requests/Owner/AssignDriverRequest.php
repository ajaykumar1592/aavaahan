<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;

class AssignDriverRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'driver_id' => 'required|exists:users,id', // Assuming drivers are users with specific role
      'booking_id' => 'required|exists:bookings,id',
    ];
  }
}
