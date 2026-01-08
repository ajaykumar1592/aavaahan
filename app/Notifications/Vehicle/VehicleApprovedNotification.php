<?php

namespace App\Notifications\Vehicle;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Vehicle;

class VehicleApprovedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $vehicle;

  public function __construct(Vehicle $vehicle)
  {
    $this->vehicle = $vehicle;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Vehicle Approved')
      ->line('Your vehicle ' . $this->vehicle->title . ' has been approved.')
      ->action('View Listing', url('/vehicles/' . $this->vehicle->id));
  }

  public function toArray($notifiable)
  {
    return [
      'vehicle_id' => $this->vehicle->id,
      'message' => 'Vehicle approved.',
    ];
  }
}
