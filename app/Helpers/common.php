<?php

if (!function_exists('format_date')) {
  /**
   * Format a date to a specific format.
   *
   * @param string|\DateTime $date
   * @param string $format
   * @return string
   */
  function format_date($date, $format = 'Y-m-d H:i:s')
  {
    if (!$date) {
      return '';
    }
    return \Carbon\Carbon::parse($date)->format($format);
  }
}

if (!function_exists('format_currency')) {
  /**
   * Format number to currency.
   *
   * @param float $amount
   * @param string $currency
   * @return string
   */
  function format_currency($amount, $currency = 'INR')
  {
    return $currency . ' ' . number_format($amount, 2);
  }
}

if (!function_exists('generate_unique_id')) {
  /**
   * Generate a unique ID with an optional prefix.
   *
   * @param string $prefix
   * @return string
   */
  function generate_unique_id($prefix = '')
  {
    return uniqid($prefix);
  }
}

if (!function_exists('handle_file_upload')) {
  /**
   * Handle file upload.
   *
   * @param \Illuminate\Http\UploadedFile $file
   * @param string $path
   * @return string|false
   */
  function handle_file_upload($file, $path = 'uploads')
  {
    if ($file && $file->isValid()) {
      return $file->store($path, 'public');
    }
    return false;
  }
}

if (!function_exists('api_response')) {
  /**
   * Standard API Response.
   *
   * @param mixed $data
   * @param string $message
   * @param bool $success
   * @param int $status
   * @return \Illuminate\Http\JsonResponse
   */
  function api_response($data = [], $message = 'Success', $success = true, $status = 200)
  {
    return response()->json([
      'success' => $success,
      'message' => $message,
      'data' => $data,
    ], $status);
  }
}
