<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;

class BookingFactory extends Factory
{
  protected $model = Booking::class;

  public function definition()
  {
    $startDate = $this->faker->dateTimeBetween('now', '+1 month');
    $endDate = Carbon::instance($startDate)->addDays(rand(1, 5));

    return [
      'user_id' => User::factory(),
      'vehicle_id' => Vehicle::factory(),
      'start_date' => $startDate,
      'end_date' => $endDate,
      'status' => 'confirmed',
      'total_amount' => $this->faker->numberBetween(5000, 20000),
    ];
  }
}
