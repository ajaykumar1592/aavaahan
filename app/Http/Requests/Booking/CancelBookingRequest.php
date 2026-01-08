<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class CancelBookingRequest extends FormRequest
{
  public function authorize()
  {
    $booking = $this->route('booking');
    return $this->user()->id === $booking->user_id || $this->user()->isAdmin();
  }

  public function rules()
  {
    return [
      'reason' => 'required|string|max:500',
    ];
  }
}
