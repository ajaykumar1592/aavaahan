<?php

namespace App\Notifications\Payment;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayoutRequestedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $amount;

  public function __construct($amount)
  {
    $this->amount = $amount;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Payout Requested')
      ->line('You have requested a payout of ' . $this->amount);
  }

  public function toArray($notifiable)
  {
    return [
      'amount' => $this->amount,
      'message' => 'Payout requested.',
    ];
  }
}
