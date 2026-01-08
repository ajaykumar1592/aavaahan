<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use Illuminate\Support\Facades\Config;

class SecurityTest extends TestCase
{

  public function test_security_headers_are_present()
  {
    $response = $this->getJson('/api/vehicles');

    $response->assertHeader('X-Frame-Options', 'DENY');
    $response->assertHeader('X-XSS-Protection', '1; mode=block');
    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('Strict-Transport-Security');
    $response->assertHeader('Content-Security-Policy');
  }

  public function test_rate_limiting_throttles_excessive_requests()
  {
    // Hit the endpoint 61 times (limit is 60)
    for ($i = 0; $i < 61; $i++) {
      $response = $this->getJson('/api/vehicles');
    }

    $response->assertStatus(429); // Too Many Requests
  }
}
