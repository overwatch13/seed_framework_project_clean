<?php
declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\BaseController;
use App\Core\Http\Response;
use App\Core\Http\Request;

/**
 * Base API Controller
 * 
 * Provides common functionality for all API controllers.
 */
abstract class BaseApiController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        
        // Set headers for API responses
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        // Handle preflight requests
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }
    
    /**
     * Handle API exceptions and return JSON error
     */
    protected function handleException(\Exception $e): void
    {
        $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
        
        Response::error($e->getMessage(), $statusCode);
    }
    
    /**
     * Validate API authentication
     */
    protected function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            Response::error('Authentication required', 401);
        }
    }
    
    /**
     * Check if user is authenticated
     */
    protected function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Get current authenticated user ID
     */
    protected function getUserId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }
    
    /**
     * Validate request data
     */
    protected function validate(array $data, array $rules): void
    {
        $validator = new \App\Core\Validation\Validator($data, $rules);
        
        if (!$validator->validate()) {
            Response::validationError($validator->getErrors());
        }
    }
    
    /**
     * Parse JSON input from request body
     */
    protected function getJsonInput(): array
    {
        $input = file_get_contents('php://input');
        return json_decode($input, true) ?? [];
    }
}
