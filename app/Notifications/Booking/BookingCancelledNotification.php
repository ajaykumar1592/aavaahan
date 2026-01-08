<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingCancelledNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $booking;

  public function __construct(Booking $booking)
  {
    $this->booking = $booking;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Booking Cancelled #' . $this->booking->id)
      ->line('Your booking has been cancelled.')
      ->line('Reason: ' . ($this->booking->cancellation_reason ?? 'Not specified'))
      ->action('View Booking', url('/bookings/' . $this->booking->id));
  }

  public function toArray($notifiable)
  {
    return [
      'booking_id' => $this->booking->id,
      'status' => 'cancelled',
      'message' => 'Your booking #' . $this->booking->id . ' was cancelled.',
    ];
  }
}
