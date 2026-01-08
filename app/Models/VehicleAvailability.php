<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleAvailability extends Model
{
  protected $fillable = ['vehicle_id', 'start_date', 'end_date', 'is_available'];

  public function vehicle()
  {
    return $this->belongsTo(Vehicle::class);
  }
}
