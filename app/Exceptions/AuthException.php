<?php
declare(strict_types=1);

namespace App\Exceptions;

/**
 * Authentication Exception
 * 
 * Thrown when authentication fails
 */
class AuthException extends AppException
{
    protected int $statusCode = 401;
    protected string $errorType = 'AuthenticationError';
}
