<?php

namespace App\Notifications\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PhoneVerificationNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $otp;

  public function __construct($otp)
  {
    $this->otp = $otp;
  }

  public function via($notifiable)
  {
    return ['database']; // Can add SMS channel here
  }

  public function toArray($notifiable)
  {
    return [
      'otp' => $this->otp,
      'message' => 'Your OTP is ' . $this->otp,
    ];
  }
}
