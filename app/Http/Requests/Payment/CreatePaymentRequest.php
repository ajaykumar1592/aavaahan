<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentRequest extends FormRequest
{
  public function authorize()
  {
    return true;
  }

  public function rules()
  {
    return [
      'booking_id' => 'required|exists:bookings,id',
      'payment_method' => 'required|string|in:card,upi,netbanking,wallet',
    ];
  }
}
