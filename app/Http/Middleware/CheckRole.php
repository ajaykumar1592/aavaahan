<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next, string $role): Response
  {
    $roles = explode('|', $role);

    if ($request->user() && $request->user()->hasAnyRole($roles)) {
      return $next($request);
    }

    if ($request->expectsJson()) {
      return response()->json(['message' => 'Unauthorized. Required roles: ' . implode(', ', $roles)], 403);
    }

    return redirect()->route('dashboard')->with('error', 'You do not have access to this area.');
  }
}
