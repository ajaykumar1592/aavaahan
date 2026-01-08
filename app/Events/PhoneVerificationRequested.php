<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PhoneVerificationRequested
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  public $user;
  public $otp;

  public function __construct(User $user, string $otp)
  {
    $this->user = $user;
    $this->otp = $otp;
  }
}
