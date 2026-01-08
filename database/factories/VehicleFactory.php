<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehicle;
use App\Models\User;

class VehicleFactory extends Factory
{
  protected $model = Vehicle::class;

  public function definition()
  {
    return [
      'user_id' => User::factory(),
      'vehicle_brand_id' => \App\Models\VehicleBrand::factory(),
      'vehicle_model_id' => \App\Models\VehicleModel::factory(),
      'title' => $this->faker->word() . ' ' . $this->faker->year(),
      'slug' => $this->faker->unique()->slug(),
      'description' => $this->faker->paragraph(),
      'type' => 'Car',
      'year' => $this->faker->year(),
      'daily_rate' => $this->faker->numberBetween(1000, 10000),
      'is_available' => true,
      'is_featured' => true,
      'status' => 'active',
      'seating_capacity' => 4,
    ];
  }
}
