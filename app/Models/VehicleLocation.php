<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleLocation extends Model
{
  protected $fillable = ['vehicle_id', 'address', 'city', 'state', 'zip', 'latitude', 'longitude'];

  public function vehicle()
  {
    return $this->belongsTo(Vehicle::class);
  }
}
