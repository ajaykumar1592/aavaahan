<?php

namespace App\Exceptions;

class ApiNotFoundException extends ApiException
{
  public function __construct(string $message = 'Resource Not Found')
  {
    parent::__construct($message, 404, 'NOT_FOUND');
  }
}
