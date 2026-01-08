<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
  protected $fillable = [
    'user_id',
    'address',
    'city',
    'state',
    'country',
    'zip_code',
    'bio',
    'avatar_url',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
}
