<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifiedPhone
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    if ($request->user() && $request->user()->phone_verified_at) {
      return $next($request);
    }

    if ($request->expectsJson()) {
      return response()->json(['message' => 'Your phone number is not verified.'], 403);
    }

    return redirect()->route('verification.phone.notice')
      ->with('error', 'Please verify your phone number to proceed.');
  }
}
