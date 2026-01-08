<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends BaseModel
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
    'user_id',
    'vehicle_id',
    'driver_id',
    'start_date',
    'end_date',
    'total_amount',
    'status',
    'pickup_location',
    'dropoff_location',
    'notes',
    'with_driver',
    'delivery_type',
  ];

  protected $casts = [
    'start_date' => 'datetime',
    'end_date' => 'datetime',
    'total_amount' => 'decimal:2',
    'with_driver' => 'boolean',
  ];

  /*
  |--------------------------------------------------------------------------
  | Relationships
  |--------------------------------------------------------------------------
  */

  public function renter()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  public function vehicle()
  {
    return $this->belongsTo(Vehicle::class);
  }

  public function driver()
  {
    return $this->belongsTo(Driver::class);
  }

  public function payments()
  {
    return $this->hasMany(Payment::class);
  }

  public function review()
  {
    return $this->hasOne(Review::class);
  }

  /*
  |--------------------------------------------------------------------------
  | Methods
  |--------------------------------------------------------------------------
  */

  public function calculateTotal()
  {
    // Simple logic, can be enhanced
    return $this->total_amount;
  }

  public function getStatusBadge()
  {
    $colors = [
      'pending' => 'warning',
      'confirmed' => 'primary',
      'completed' => 'success',
      'cancelled' => 'danger',
    ];

    return $colors[$this->status] ?? 'secondary';
  }

  public function canCancel()
  {
    return in_array($this->status, ['pending', 'confirmed']);
  }

  public function isOngoing()
  {
    return $this->status === 'active'; // assuming active status exists
  }
}
