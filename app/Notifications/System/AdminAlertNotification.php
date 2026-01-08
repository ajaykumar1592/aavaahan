<?php

namespace App\Notifications\System;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminAlertNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $alert;
  protected $severity;

  public function __construct($alert, $severity = 'info')
  {
    $this->alert = $alert;
    $this->severity = $severity;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Admin Alert: ' . ucfirst($this->severity))
      ->line($this->alert)
      ->action('Go to Admin Panel', url('/admin'));
  }

  public function toArray($notifiable)
  {
    return [
      'severity' => $this->severity,
      'message' => $this->alert,
    ];
  }
}
