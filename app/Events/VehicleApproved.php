<?php

namespace App\Events;

use App\Models\Vehicle;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VehicleApproved
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  public $vehicle;
  public $admin;

  public function __construct(Vehicle $vehicle, $admin)
  {
    $this->vehicle = $vehicle;
    $this->admin = $admin;
  }
}
