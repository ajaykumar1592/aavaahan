<?php

namespace App\Notifications\Payment;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Payment;

class PaymentSuccessNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $payment;

  public function __construct(Payment $payment)
  {
    $this->payment = $payment;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Payment Successful')
      ->line('We received your payment of ' . $this->payment->amount)
      ->action('View Receipt', url('/payments/' . $this->payment->id));
  }

  public function toArray($notifiable)
  {
    return [
      'payment_id' => $this->payment->id,
      'amount' => $this->payment->amount,
      'message' => 'Payment successful.',
    ];
  }
}
