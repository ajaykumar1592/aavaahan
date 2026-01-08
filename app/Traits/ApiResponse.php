<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
  protected function success($data = null, string $message = 'Success', int $code = 200, array $meta = []): JsonResponse
  {
    return response()->json([
      'success' => true,
      'message' => $message,
      'data' => $data,
      'meta' => array_merge([
        'timestamp' => now()->toIso8601String(),
        'version' => '1.0'
      ], $meta),
    ], $code);
  }

  protected function error(string $message, $errors = null, int $code = 400, string $errorCode = 'ERROR', array $meta = []): JsonResponse
  {
    $response = [
      'success' => false,
      'message' => $message,
      'code' => $errorCode,
      'meta' => array_merge([
        'timestamp' => now()->toIso8601String(),
        'trace_id' => request()->header('X-Trace-ID') ?? (string) \Illuminate\Support\Str::uuid()
      ], $meta),
    ];

    if ($errors !== null) {
      $response['errors'] = $errors;
    }

    return response()->json($response, $code);
  }

  protected function unauthorized(string $message = 'Unauthorized'): JsonResponse
  {
    return $this->error($message, null, 401, 'UNAUTHORIZED');
  }

  protected function forbidden(string $message = 'Forbidden'): JsonResponse
  {
    return $this->error($message, null, 403, 'FORBIDDEN');
  }

  protected function notFound(string $message = 'Resource Not Found'): JsonResponse
  {
    return $this->error($message, null, 404, 'NOT_FOUND');
  }

  protected function validationError($errors, string $message = 'Validation Failed'): JsonResponse
  {
    return $this->error($message, $errors, 422, 'VALIDATION_ERROR');
  }
}
