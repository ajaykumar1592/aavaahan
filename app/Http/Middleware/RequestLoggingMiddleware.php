<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RequestLoggingMiddleware
{
  public function handle(Request $request, Closure $next): Response
  {
    $startTime = microtime(true);

    $response = $next($request);

    $duration = microtime(true) - $startTime;

    Log::info('API Request', [
      'method' => $request->method(),
      'url' => $request->fullUrl(),
      'ip' => $request->ip(),
      'user_id' => $request->user()?->id,
      'duration' => round($duration * 1000, 2) . 'ms',
      'status' => $response->getStatusCode(),
      'payload' => $this->sanitizePayload($request->all()),
    ]);

    return $response;
  }

  private function sanitizePayload(array $payload): array
  {
    $sensitiveKeys = ['password', 'password_confirmation', 'token', 'secret', 'credit_card', 'cvv'];

    foreach ($payload as $key => $value) {
      if (in_array(strtolower($key), $sensitiveKeys)) {
        $payload[$key] = '***';
      } elseif (is_array($value)) {
        $payload[$key] = $this->sanitizePayload($value);
      }
    }

    return $payload;
  }
}
