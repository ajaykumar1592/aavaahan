<?php

namespace App\Notifications\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountStatusNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $status;

  public function __construct($status)
  {
    $this->status = $status;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Account Status Update')
      ->line('Your account status has changed to: ' . $this->status);
  }

  public function toArray($notifiable)
  {
    return [
      'status' => $this->status,
      'message' => 'Account status changed.',
    ];
  }
}
