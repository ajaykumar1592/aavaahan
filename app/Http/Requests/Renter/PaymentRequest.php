<?php

namespace App\Http\Requests\Renter;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'booking_id' => 'required|exists:bookings,id',
      'amount' => 'required|numeric|min:1',
      'payment_method' => 'required|string|in:card,upi,wallet,netbanking',
    ];
  }
}
