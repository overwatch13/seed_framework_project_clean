<?php
declare(strict_types=1);

namespace App\Exceptions;

use Exception;

/**
 * Base Application Exception
 */
abstract class AppException extends Exception
{
    protected int $statusCode = 500;
    protected string $errorType = 'ServerError';
    
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
    
    public function getErrorType(): string
    {
        return $this->errorType;
    }
    
    public function toArray(): array
    {
        return [
            'error' => [
                'type' => $this->getErrorType(),
                'message' => $this->getMessage(),
                'code' => $this->getCode(),
                'status' => $this->getStatusCode()
            ]
        ];
    }
}
