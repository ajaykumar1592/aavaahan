<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
  /** @use HasFactory<\Database\Factories\UserFactory> */
  use HasFactory, Notifiable;

  /**
   * The attributes that are mass assignable.
   *
   * @var list<string>
   */
  protected $fillable = [
    'name',
    'email',
    'password',
    'role', // Keeping this if used by simple auth
    'role_id', // Keeping this if used by simple auth
    // Add other fillables if needed
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var list<string>
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
    ];
  }

  /*
  |--------------------------------------------------------------------------
  | Relationships
  |--------------------------------------------------------------------------
  */

  public function roles()
  {
    return $this->belongsToMany(Role::class);
  }

  // Keeping simple 1:N relationship if needed for fallback
  public function role()
  {
    return $this->belongsTo(Role::class);
  }

  public function vehicles()
  {
    return $this->hasMany(Vehicle::class);
  }

  public function bookings()
  {
    return $this->hasMany(Booking::class);
  }

  public function payments()
  {
    return $this->hasMany(Payment::class);
  }

  public function reviews()
  {
    return $this->hasMany(Review::class);
  }

  public function profile()
  {
    return $this->hasOne(UserProfile::class);
  }

  public function documents()
  {
    return $this->hasMany(UserDocument::class);
  }

  /*
  |--------------------------------------------------------------------------
  | Methods
  |--------------------------------------------------------------------------
  */

  public function getFullName()
  {
    return $this->name;
  }

  public function hasRole($role)
  {
    if (is_string($role)) {
      return $this->roles->contains('slug', $role) ||
        ($this->role instanceof Role && $this->role->slug === $role) ||
        $this->role === $role;
    }
    return !!$role->intersect($this->roles)->count();
  }

  public function hasAnyRole(array $roles)
  {
    foreach ($roles as $role) {
      if ($this->hasRole($role)) {
        return true;
      }
    }
    return false;
  }

  public function isAdmin()
  {
    return $this->hasRole('admin');
  }

  public function isOwner()
  {
    return $this->hasRole('owner');
  }

  public function isRenter()
  {
    return $this->hasRole('renter');
  }
}
