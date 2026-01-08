<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiBaseController extends Controller
{
  use \App\Traits\ApiResponse;

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    // API specific initialization
  }

  // Trait methods are now available directly:
  // $this->success(...), $this->error(...)
}
