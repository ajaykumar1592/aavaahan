<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends BaseModel
{
  use HasFactory;

  protected $fillable = [
    'booking_id',
    'user_id',
    'transaction_id',
    'payment_method',
    'amount',
    'currency',
    'status',
    'gateway_response',
  ];

  protected $casts = [
    'amount' => 'decimal:2',
    'gateway_response' => 'array',
  ];

  /*
  |--------------------------------------------------------------------------
  | Relationships
  |--------------------------------------------------------------------------
  */

  public function booking()
  {
    return $this->belongsTo(Booking::class);
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  /*
  |--------------------------------------------------------------------------
  | Methods
  |--------------------------------------------------------------------------
  */

  public function isSuccessful()
  {
    return $this->status === 'successful';
  }

  public function getFormattedAmount()
  {
    return format_currency($this->amount, $this->currency ?? 'INR');
  }

  public function initiateRefund()
  {
    // Implementation logic for refund
    $this->update(['status' => 'refunded']);
    return true;
  }
}
