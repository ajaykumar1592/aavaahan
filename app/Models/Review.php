<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends BaseModel
{
  use HasFactory;

  protected $fillable = [
    'booking_id',
    'user_id',
    'reviewable_id',
    'reviewable_type',
    'rating',
    'comment',
    'is_published',
  ];

  protected $casts = [
    'rating' => 'integer',
    'is_published' => 'boolean',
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

  public function reviewer()
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  public function reviewable()
  {
    return $this->morphTo();
  }

  /*
  |--------------------------------------------------------------------------
  | Methods
  |--------------------------------------------------------------------------
  */

  public function isPositive()
  {
    return $this->rating >= 4;
  }

  public function getRatingStars()
  {
    return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
  }

  public function canEdit()
  {
    // Example logic: allow edit if created within 24 hours
    return $this->created_at->diffInHours(now()) < 24;
  }
}
