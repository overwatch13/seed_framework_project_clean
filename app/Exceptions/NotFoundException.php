<?php
declare(strict_types=1);

namespace App\Exceptions;

/**
 * Not Found Exception
 * 
 * Thrown when a resource is not found
 */
class NotFoundException extends AppException
{
    protected int $statusCode = 404;
    protected string $errorType = 'NotFoundError';
}
