<?php

namespace App\Exceptions;

use Exception;

class ApiException extends Exception
{
  protected $statusCode;
  protected $errorCode;

  public function __construct(string $message, int $statusCode = 400, string $errorCode = 'API_ERROR')
  {
    parent::__construct($message);
    $this->statusCode = $statusCode;
    $this->errorCode = $errorCode;
  }

  public function getStatusCode(): int
  {
    return $this->statusCode;
  }

  public function getErrorCode(): string
  {
    return $this->errorCode;
  }
}
