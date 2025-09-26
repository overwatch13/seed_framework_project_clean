<?php
declare(strict_types=1);

namespace App\Core;

use Exception;

/**
 * Base Controller
 * 
 * Provides common functionality for all controllers.
 */
abstract class BaseController
{
    protected array $data = [];
    protected string $layout = 'main';
    
    public function __construct()
    {
        // Initialize session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Set data to pass to view
     */
    protected function setData(string $key, mixed $value): void
    {
        $this->data[$key] = $value;
    }
    
    /**
     * Get data value
     */
    protected function getData(string $key, mixed $default = null): mixed
    {
        return $this->data[$key] ?? $default;
    }
    
    /**
     * Render a view
     */
    protected function render(string $view, array $data = []): void
    {
        // Set proper HTML content type
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=UTF-8');
        }
        
        $this->data = array_merge($this->data, $data);
        
        $viewFile = __DIR__ . '/../app/Views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View file not found: {$viewFile}");
        }
        
        // Extract data to variables
        extract($this->data);
        
        // Start output buffering
        ob_start();
        
        // Include the view file
        include $viewFile;
        
        // Get the content
        $content = ob_get_clean();
        
        // Render with layout if specified
        if ($this->layout) {
            $this->renderLayout($content);
        } else {
            echo $content;
        }
    }
    
    /**
     * Render content with layout
     */
    private function renderLayout(string $content): void
    {
        $layoutFile = __DIR__ . '/../app/Views/layouts/' . $this->layout . '.php';
        
        if (!file_exists($layoutFile)) {
            throw new Exception("Layout file not found: {$layoutFile}");
        }
        
        // Make content and data available to layout
        $this->data['content'] = $content;
        extract($this->data);
        
        include $layoutFile;
    }
    
    /**
     * Set layout to use
     */
    protected function setLayout(string $layout): void
    {
        $this->layout = $layout;
    }
    
    /**
     * Disable layout rendering
     */
    protected function disableLayout(): void
    {
        $this->layout = '';
    }
    
    /**
     * Redirect to URL
     */
    protected function redirect(string $url, int $statusCode = 302): void
    {
        header("Location: {$url}", true, $statusCode);
        exit;
    }
    
    /**
     * Return JSON response
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Check if request is AJAX
     */
    protected function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Get POST data
     */
    protected function getPost(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_POST;
        }
        return $_POST[$key] ?? $default;
    }
    
    /**
     * Get GET data
     */
    protected function getGet(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }
    
    /**
     * Validate CSRF token
     */
    protected function validateCsrfToken(string $token = null): bool
    {
        $token = $token ?? $this->getPost('_token') ?? $this->getPost('csrf_token');
        return $token && hash_equals($_SESSION['_token'] ?? '', $token);
    }
    
    /**
     * Validate CSRF token or throw exception
     */
    protected function validateCsrf(): void
    {
        if (!$this->validateCsrfToken()) {
            throw new Exception('Invalid CSRF token');
        }
    }
    
    /**
     * Generate CSRF token
     */
    protected function generateCsrfToken(): string
    {
        if (!isset($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_token'];
    }
}
