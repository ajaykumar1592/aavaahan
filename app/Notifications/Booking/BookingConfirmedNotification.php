<?php

namespace App\Notifications\Booking;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingConfirmedNotification extends Notification implements ShouldQueue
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
      ->subject('Booking Confirmed #' . $this->booking->id)
      ->line('Your booking has been confirmed.')
      ->line('Vehicle: ' . $this->booking->vehicle->title)
      ->line('Start Date: ' . $this->booking->start_date)
      ->action('View Booking', url('/bookings/' . $this->booking->id))
      ->line('Thank you for using our application!');
  }

  public function toArray($notifiable)
  {
    return [
      'booking_id' => $this->booking->id,
      'status' => 'confirmed',
      'message' => 'Your booking #' . $this->booking->id . ' is confirmed.',
    ];
  }
}
