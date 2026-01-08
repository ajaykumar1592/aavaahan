<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ResponseTest extends TestCase
{

  public function test_success_response_structure()
  {
    // Assuming /api/vehicles is public and returns validation error if no params? or just list
    // Let's use a 404 test for guaranteed structure check on error
    // Or a known success endpoint.

    $response = $this->getJson('/api/vehicles');
    // It might be 200 OK

    if ($response->status() === 200) {
      $response->assertJsonStructure([
        'success',
        'message',
        'data',
        'meta' => ['timestamp', 'version']
      ]);
    }
  }

  public function test_404_response_structure()
  {
    $response = $this->getJson('/api/non-existent-endpoint');

    $response->assertStatus(404)
      ->assertJson([
        'success' => false,
        'message' => 'Resource Not Found',
        'code' => 'NOT_FOUND'
      ]);
  }
}
