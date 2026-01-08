<?php

namespace App\Notifications\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class WelcomeNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $user;

  public function __construct(User $user)
  {
    $this->user = $user;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Welcome to Aavahan')
      ->line('Welcome ' . $this->user->name . '!')
      ->line('We are glad to have you.')
      ->action('Get Started', url('/dashboard'));
  }

  public function toArray($notifiable)
  {
    return [
      'message' => 'Welcome to Aavahan!',
    ];
  }
}
