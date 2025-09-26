<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Middleware Interface
 * 
 * All middleware classes must implement this interface.
 */
interface MiddlewareInterface
{
    /**
     * Handle the request
     * 
     * @param callable $next The next middleware in the chain
     * @return mixed
     */
    public function handle(callable $next);
}
