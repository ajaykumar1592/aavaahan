<?php

namespace App\Notifications\Payment;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Payment;

class PaymentFailedNotification extends Notification implements ShouldQueue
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
      ->subject('Payment Failed')
      ->line('Your payment processing failed.')
      ->action('Retry Payment', url('/bookings/' . $this->payment->booking_id . '/pay'));
  }

  public function toArray($notifiable)
  {
    return [
      'payment_id' => $this->payment->id,
      'message' => 'Payment failed.',
    ];
  }
}
