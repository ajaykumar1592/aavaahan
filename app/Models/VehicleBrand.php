<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleBrand extends Model
{
  use HasFactory;
  protected $fillable = ['name', 'slug', 'logo_url'];

  public function vehicles()
  {
    return $this->hasMany(Vehicle::class);
  }
}
