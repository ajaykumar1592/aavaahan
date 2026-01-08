<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class ApiDocumentationController extends Controller
{
  public function index()
  {
    $path = storage_path('api-docs/openapi.json');

    if (!File::exists($path)) {
      return response()->json(['message' => 'Documentation not found'], 404);
    }

    $content = File::get($path);
    return response($content)->header('Content-Type', 'application/json');
  }
}
