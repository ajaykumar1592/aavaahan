<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminBaseController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    // Admin specific initialization
  }

  /**
   * Send a success response.
   *
   * @param mixed $data
   * @param string $message
   * @param int $code
   * @return \Illuminate\Http\JsonResponse
   */
  protected function sendSuccess($data, string $message = 'Success', int $code = 200)
  {
    return response()->json([
      'success' => true,
      'message' => $message,
      'data' => $data,
    ], $code);
  }

  /**
   * Send an error response.
   *
   * @param string $message
   * @param int $code
   * @return \Illuminate\Http\JsonResponse
   */
  protected function sendError(string $message = 'Error', int $code = 400)
  {
    return response()->json([
      'success' => false,
      'message' => $message,
    ], $code);
  }
}
