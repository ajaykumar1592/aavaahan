<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class VerifyPaymentRequest extends FormRequest
{
  public function authorize()
  {
    return true;
  }

  public function rules()
  {
    return [
      'razorpay_order_id' => 'required|string',
      'razorpay_payment_id' => 'required|string',
      'razorpay_signature' => 'required|string',
    ];
  }
}
