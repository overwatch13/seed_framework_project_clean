<?php
declare(strict_types=1);

namespace App\Exceptions;

/**
 * Validation Exception
 * 
 * Thrown when validation fails
 */
class ValidationException extends AppException
{
    protected int $statusCode = 422;
    protected string $errorType = 'ValidationError';
    private array $errors = [];
    
    public function __construct(array $errors, string $message = 'Validation failed')
    {
        parent::__construct($message);
        $this->errors = $errors;
    }
    
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    public function toArray(): array
    {
        return [
            'error' => [
                'type' => $this->getErrorType(),
                'message' => $this->getMessage(),
                'status' => $this->getStatusCode(),
                'errors' => $this->errors
            ]
        ];
    }
}
