<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Role;

class VehicleTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    // Setup Roles
    Role::create(['id' => 1, 'name' => 'admin', 'slug' => 'admin']);
    Role::create(['id' => 2, 'name' => 'owner', 'slug' => 'owner']);
    Role::create(['id' => 3, 'name' => 'renter', 'slug' => 'renter']);
  }

  public function test_can_list_vehicles()
  {
    // Create 5 active vehicles
    $user = User::factory()->create();
    $user->roles()->attach(2);

    Vehicle::factory()->count(5)->create(['user_id' => $user->id, 'status' => 'active']);

    $response = $this->getJson('/api/vehicles');

    $response->assertStatus(200)
      ->assertJsonCount(5, 'data');
  }

  public function test_owner_can_create_vehicle()
  {
    $owner = User::factory()->create();
    $owner->roles()->attach(2); // Owner role

    $response = $this->actingAs($owner)->postJson('/api/vehicles', [
      'title' => 'New SUV',
      'description' => 'Great car',
      'brand' => 'Toyota',
      'model' => 'Fortuner',
      'year' => 2023,
      'daily_rate' => 5000,
      'type' => 'SUV',
      'fuel_type' => 'Diesel',
      'transmission' => 'Automatic',
      'seats' => 7,
      'city' => 'Delhi'
    ]);

    $response->assertStatus(201);
    $this->assertDatabaseHas('vehicles', ['title' => 'New SUV']);
  }

  public function test_renter_cannot_create_vehicle()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3); // Renter

    $response = $this->actingAs($renter)->postJson('/api/vehicles', [
      'title' => 'Fail Car',
      // ... data
    ]);

    $response->assertStatus(403);
  }

  public function test_can_search_vehicles()
  {
    $user = User::factory()->create();
    $user->roles()->attach(2);

    Vehicle::factory()->create(['user_id' => $user->id, 'brand' => 'Tesla', 'status' => 'active']);
    Vehicle::factory()->create(['user_id' => $user->id, 'brand' => 'Ford', 'status' => 'active']);

    $response = $this->getJson('/api/vehicles/search?brand=Tesla');

    $response->assertStatus(200)
      ->assertJsonCount(1, 'data')
      ->assertJsonPath('data.0.brand', 'Tesla');
  }

  public function test_check_availability()
  {
    $user = User::factory()->create();
    $user->roles()->attach(2);
    $vehicle = Vehicle::factory()->create(['user_id' => $user->id, 'status' => 'active']);

    $response = $this->getJson("/api/vehicles/{$vehicle->id}/availability?start_date=2024-01-01&end_date=2024-01-05");

    $response->assertStatus(200);
    // Depending on implementation, might return { available: true }
  }
}
