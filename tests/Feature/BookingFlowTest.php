<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();

    // Seed roles
    Role::updateOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
    Role::updateOrCreate(['slug' => 'owner'], ['name' => 'Owner']);
    Role::updateOrCreate(['slug' => 'renter'], ['name' => 'Renter']);
  }

  public function test_guest_search_and_redirect_to_login()
  {
    $vehicle = Vehicle::factory()->create(['is_available' => true, 'status' => 'active']);

    // 1. Guest views vehicle details
    $response = $this->get(route('vehicles.show', $vehicle->id));
    $response->assertStatus(200);

    // 2. Guest tries to book
    $response = $this->get(route('renter.bookings.create', $vehicle->id));
    $response->assertRedirect(route('login'));
  }

  public function test_complete_booking_flow_for_renter()
  {
    $renter = User::factory()->create(['role' => 'renter', 'phone_verified_at' => now()]);
    $vehicle = Vehicle::factory()->create(['is_available' => true, 'status' => 'active']);

    $this->actingAs($renter);

    // 1. Visit booking create page
    $response = $this->get(route('renter.bookings.create', $vehicle->id));
    $response->assertStatus(200);

    // 2. Submit booking request
    $response = $this->post(route('renter.bookings.store'), [
      'vehicle_id' => $vehicle->id,
      'dates' => now()->addDays(1)->format('Y-m-d') . ' to ' . now()->addDays(3)->format('Y-m-d'),
      'delivery_type' => 'pickup',
      'with_driver' => 0,
    ]);

    $booking = Booking::first();
    $this->assertNotNull($booking);
    $response->assertRedirect(route('renter.bookings.payment', $booking->id));

    // 3. Verify session state
    $this->assertEquals('payment', session('booking_step'));
    $this->assertEquals($booking->id, session('active_booking_id'));

    // 4. Try to access confirmation step out of order
    $response = $this->get(route('renter.bookings.confirmation', $booking->id));
    $response->assertRedirect(route('renter.bookings.create'));

    // 5. Proceed to payment
    $response = $this->get(route('renter.bookings.payment', $booking->id));
    $response->assertStatus(200);

    // 6. Process payment
    $response = $this->post(route('renter.bookings.process-payment', $booking->id), [
      'booking_id' => $booking->id,
      'amount' => $booking->total_amount,
      'payment_method' => 'card'
    ]);

    $response->assertRedirect(route('renter.bookings.confirmation', $booking->id));
    $this->assertEquals('confirm', session('booking_step'));

    // 7. View confirmation
    $response = $this->get(route('renter.bookings.confirmation', $booking->id));
    $response->assertStatus(200);

    // 8. Verify session cleared after confirmation
    $this->assertFalse(session()->has('booking_step'));
  }

  public function test_booking_protection_for_unverified_phone()
  {
    $renter = User::factory()->create(['role' => 'renter', 'phone_verified_at' => null]);
    $vehicle = Vehicle::factory()->create();

    $this->actingAs($renter);

    $response = $this->get(route('renter.bookings.create', $vehicle->id));
    $response->assertRedirect(route('verification.phone.notice'));
  }
}
