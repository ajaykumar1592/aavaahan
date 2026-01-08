<?php

namespace App\Listeners;

use App\Events\NewBookingRequest;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyOwnerOnBookingRequest implements ShouldQueue
{
  use InteractsWithQueue;

  public function __construct()
  {
    //
  }

  public function handle(NewBookingRequest $event): void
  {
    Log::info("Handling NewBookingRequest for booking {$event->booking->id}");
    // Logic to find owner and notify
    // $owner = $event->booking->vehicle->owner;
    // NotificationService::sendToOwner($owner, ...);
  }
}
