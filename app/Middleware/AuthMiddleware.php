<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Authentication Middleware
 * 
 * Checks if user is authenticated before allowing access.
 */
class AuthMiddleware implements MiddlewareInterface
{
    public function handle(callable $next)
    {
        if (!$this->isAuthenticated()) {
            if ($this->isAjaxRequest()) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Authentication required']);
                exit();
            } else {
                header('Location: /login');
                exit();
            }
        }

        return $next();
    }

    private function isAuthenticated(): bool
    {
        // Check if user is logged in (customize based on your auth system)
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
