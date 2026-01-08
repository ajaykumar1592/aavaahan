<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
  public function run(): void
  {
    $drivers = [
      [
        'name' => 'Rajesh Kumar',
        'rating' => 4.8,
        'experience_years' => 12,
        'languages' => ['English', 'Hindi', 'Punjabi'],
        'daily_rate' => 1200,
        'status' => 'active',
        'bio' => 'Professional chauffeur with expert knowledge of local routes and safe driving practices.'
      ],
      [
        'name' => 'Amit Sharma',
        'rating' => 4.9,
        'experience_years' => 8,
        'languages' => ['English', 'Hindi'],
        'daily_rate' => 1000,
        'status' => 'active',
        'bio' => 'Experienced driver specialized in luxury vehicle handling and long-distance travel.'
      ],
      [
        'name' => 'Suresh Singh',
        'rating' => 4.7,
        'experience_years' => 15,
        'languages' => ['Hindi', 'Haryanvi'],
        'daily_rate' => 900,
        'status' => 'active',
        'bio' => 'Very reliable and punctual driver with a clean track record for over a decade.'
      ],
      [
        'name' => 'Vikram Aditya',
        'rating' => 4.9,
        'experience_years' => 5,
        'languages' => ['English', 'Hindi', 'Marathi'],
        'daily_rate' => 1100,
        'status' => 'active',
        'bio' => 'Tech-savvy and well-spoken driver who ensures a comfortable and premium experience.'
      ],
    ];

    foreach ($drivers as $driver) {
      Driver::create($driver);
    }
  }
}
