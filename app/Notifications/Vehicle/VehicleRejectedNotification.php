<?php

namespace App\Notifications\Vehicle;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Vehicle;

class VehicleRejectedNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $vehicle;
  protected $reason;

  public function __construct(Vehicle $vehicle, $reason)
  {
    $this->vehicle = $vehicle;
    $this->reason = $reason;
  }

  public function via($notifiable)
  {
    return ['mail', 'database'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Vehicle Rejected')
      ->line('Your vehicle ' . $this->vehicle->title . ' was rejected.')
      ->line('Reason: ' . $this->reason);
  }

  public function toArray($notifiable)
  {
    return [
      'vehicle_id' => $this->vehicle->id,
      'message' => 'Vehicle rejected.',
    ];
  }
}
