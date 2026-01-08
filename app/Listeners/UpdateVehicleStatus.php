<?php

namespace App\Listeners;

use App\Events\VehicleApproved;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class UpdateVehicleStatus
{
  protected $notificationService;

  public function __construct(NotificationService $notificationService)
  {
    $this->notificationService = $notificationService;
  }

  public function handle(VehicleApproved $event): void
  {
    Log::info("Vehicle {$event->vehicle->id} approved, sending notification.");
    $this->notificationService->sendVehicleApproved($event->vehicle);
  }
}
