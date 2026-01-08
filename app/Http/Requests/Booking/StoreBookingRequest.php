<?php

namespace App\Http\Requests\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
  public function authorize()
  {
    return true; // Auth middleware handles user presence
  }

  public function rules()
  {
    return [
      'vehicle_id' => 'required|exists:vehicles,id',
      'start_date' => 'required|date|after:now',
      'end_date' => 'required|date|after:start_date',
      'booking_type' => 'required|in:self_drive,with_driver',
      'pickup_location' => 'required|string|max:255',
      'dropoff_location' => 'nullable|string|max:255',
    ];
  }
}
