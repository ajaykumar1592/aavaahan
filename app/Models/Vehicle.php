<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VehicleImage;
use App\Models\VehicleFeature;
use App\Models\VehicleLocation;
use App\Models\VehicleAvailability;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;

class Vehicle extends BaseModel
{
  use HasFactory, SoftDeletes;

  protected $fillable = [
    'user_id',
    'vehicle_brand_id',
    'vehicle_model_id',
    'title',
    'slug',
    'description',
    'type',
    'status',
    'daily_rate',
    'hourly_rate',
    'fuel_type',
    'transmission',
    'year',
    'seating_capacity',
    'location',
    'latitude',
    'longitude',
    'is_available',
    'is_featured',
    'old_price',
    'rating',
  ];

  protected $casts = [
    'daily_rate' => 'decimal:2',
    'hourly_rate' => 'decimal:2',
    'year' => 'integer',
    'seating_capacity' => 'integer',
    'latitude' => 'decimal:8',
    'longitude' => 'decimal:8',
    'is_available' => 'boolean',
    'is_featured' => 'boolean',
  ];

  /*
  |--------------------------------------------------------------------------
  | Relationships
  |--------------------------------------------------------------------------
  */

  public function owner()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  public function bookings()
  {
    return $this->hasMany(Booking::class);
  }

  public function images()
  {
    return $this->hasMany(VehicleImage::class);
  }

  public function features()
  {
    return $this->hasMany(VehicleFeature::class);
  }

  public function locations()
  {
    return $this->hasMany(VehicleLocation::class);
  }

  public function availability()
  {
    return $this->hasMany(VehicleAvailability::class);
  }

  public function reviews()
  {
    return $this->morphMany(Review::class, 'reviewable');
  }

  public function brand()
  {
    return $this->belongsTo(VehicleBrand::class, 'vehicle_brand_id');
  }

  public function model()
  {
    return $this->belongsTo(VehicleModel::class, 'vehicle_model_id');
  }

  /*
  |--------------------------------------------------------------------------
  | Scopes
  |--------------------------------------------------------------------------
  */

  public function scopeAvailable($query)
  {
    return $query->where('status', 'active'); // simplified logic
  }

  public function scopeFeatured($query)
  {
    return $query->where('is_featured', true);
  }

  /*
  |--------------------------------------------------------------------------
  | Methods
  |--------------------------------------------------------------------------
  */

  public function isAvailable()
  {
    return $this->status === 'active';
  }

  public function getDailyRate()
  {
    return format_currency((float) $this->daily_rate);
  }

  public function getThumbnailUrlAttribute()
  {
    return $this->images->where('is_featured', true)->first()->url
      ?? $this->images->first()->url
      ?? null;
  }
}
