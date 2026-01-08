<?php

namespace App\Notifications\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DocumentVerifiedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Documents Verified')
      ->line('Your documents have been verified successfully.');
  }

  public function toArray($notifiable)
  {
    return [
      'message' => 'Documents verified.',
    ];
  }
}
