<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    api: __DIR__ . '/../routes/api.php',
    commands: __DIR__ . '/../routes/console.php',
    channels: __DIR__ . '/../routes/channels.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->redirectGuestsTo(fn() => route('login'));

    $middleware->alias([
      'role' => \App\Http\Middleware\CheckRole::class,
      'vehicle.owner' => \App\Http\Middleware\CheckVehicleOwner::class,
      'booking.access' => \App\Http\Middleware\CheckBookingAccess::class,
      'verified.phone' => \App\Http\Middleware\VerifiedPhone::class,
      'verified.email' => \App\Http\Middleware\EnsureEmailIsVerified::class,
      'booking.in.progress' => \App\Http\Middleware\BookingInProgress::class,
    ]);

    // Register Global Middleware for API
    $middleware->api(prepend: [
      \App\Http\Middleware\SecurityHeadersMiddleware::class,
      \App\Http\Middleware\RequestLoggingMiddleware::class,
    ]);

    // Rate Limiting is applied via routes usually, but can be global here if desired.
    // We will keep it per route in api.php usually, but here is global config capability.

    // CORS Configuration
    $middleware->validateCsrfTokens(except: [
      'api/*',
      'stripe/*',
      'razorpay/*',
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
      if ($request->is('api/*')) {
        $response = new class {
          use \App\Traits\ApiResponse;
        };

        if ($e instanceof \Illuminate\Validation\ValidationException) {
          return $response->validationError($e->errors(), $e->getMessage());
        }

        if ($e instanceof \Illuminate\Auth\AuthenticationException) {
          return $response->unauthorized('Unauthenticated');
        }

        if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException || $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
          return $response->notFound('Resource Not Found');
        }

        if ($e instanceof \App\Exceptions\ApiException) {
          return $response->error($e->getMessage(), null, $e->getStatusCode(), $e->getErrorCode());
        }

        // Default
        return $response->error(
          $e->getMessage(),
          config('app.debug') ? $e->getTrace() : null,
          method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500
        );
      }
    });
  })->create();
