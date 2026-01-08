<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class DriverAssignedNotification extends Notification implements ShouldQueue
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
      ->subject('Driver Assigned for Booking #' . $this->booking->id)
      ->line('A driver has been assigned to your booking.')
      // ->line('Driver Name: ' . $this->booking->driver->name)
      ->action('View Driver Details', url('/bookings/' . $this->booking->id));
  }

  public function toArray($notifiable)
  {
    return [
      'booking_id' => $this->booking->id,
      'message' => 'A driver has been assigned to your booking.',
    ];
  }
}
