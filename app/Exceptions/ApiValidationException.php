<?php

namespace App\Exceptions;

class ApiValidationException extends ApiException
{
  public function __construct(string $message = 'Validation Failed')
  {
    parent::__construct($message, 422, 'VALIDATION_ERROR');
  }
}
