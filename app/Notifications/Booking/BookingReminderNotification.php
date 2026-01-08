<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingReminderNotification extends Notification implements ShouldQueue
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
      ->subject('Upcoming Booking Reminder')
      ->line('Your booking starts tomorrow.')
      ->action('View Details', url('/bookings/' . $this->booking->id));
  }

  public function toArray($notifiable)
  {
    return [
      'booking_id' => $this->booking->id,
      'message' => 'Reminder: Your booking starts tomorrow.',
    ];
  }
}
