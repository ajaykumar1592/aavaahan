<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
  use HasFactory;

  protected $fillable = [
    'owner_id',
    'name',
    'license_number',
    'phone',
    'photo_url',
    'rating',
    'experience_years',
    'languages',
    'daily_rate',
    'status', // active, busy, offline
    'bio'
  ];

  protected $casts = [
    'languages' => 'array',
    'daily_rate' => 'decimal:2',
    'rating' => 'decimal:1',
  ];
}
