<?php

namespace App\Notifications\Vehicle;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Vehicle;

class MaintenanceReminderNotification extends Notification implements ShouldQueue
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
      ->subject('Maintenance Reminder')
      ->line('Friendly reminder to check maintenance for ' . $this->vehicle->title)
      ->action('Log Maintenance', url('/vehicles/' . $this->vehicle->id));
  }

  public function toArray($notifiable)
  {
    return [
      'vehicle_id' => $this->vehicle->id,
      'message' => 'Maintenance reminder.',
    ];
  }
}
