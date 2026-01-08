<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingCompletedNotification extends Notification implements ShouldQueue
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
      ->subject('Booking Completed')
      ->line('Your booking has been marked as completed.')
      ->line('Please rate your experience.')
      ->action('Rate Now', url('/bookings/' . $this->booking->id . '/review'));
  }

  public function toArray($notifiable)
  {
    return [
      'booking_id' => $this->booking->id,
      'message' => 'Booking completed. Please leave a review.',
    ];
  }
}
