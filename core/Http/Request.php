<?php
declare(strict_types=1);

namespace App\Core\Http;

/**
 * HTTP Request Helper
 * 
 * Provides methods to handle HTTP request data.
 */
class Request
{
    private array $data = [];
    private array $files = [];
    
    public function __construct()
    {
        $this->data = array_merge($_GET, $_POST);
        $this->files = $_FILES;
        
        // Handle JSON input
        if ($this->isJson()) {
            $jsonData = json_decode(file_get_contents('php://input'), true) ?? [];
            $this->data = array_merge($this->data, $jsonData);
        }
    }
    
    /**
     * Get request data
     */
    public function get(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->data;
        }
        
        return $this->data[$key] ?? $default;
    }
    
    /**
     * Check if request has data
     */
    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }
    
    /**
     * Get only specified keys
     */
    public function only(array $keys): array
    {
        return array_intersect_key($this->data, array_flip($keys));
    }
    
    /**
     * Get all except specified keys
     */
    public function except(array $keys): array
    {
        return array_diff_key($this->data, array_flip($keys));
    }
    
    /**
     * Get file upload
     */
    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }
    
    /**
     * Get request method
     */
    public function method(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }
    
    /**
     * Check if request is POST
     */
    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }
    
    /**
     * Check if request is GET
     */
    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }
    
    /**
     * Check if request is AJAX
     */
    public function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
    
    /**
     * Check if request expects JSON
     */
    public function wantsJson(): bool
    {
        return $this->isAjax() || 
               (isset($_SERVER['HTTP_ACCEPT']) && 
                str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));
    }
    
    /**
     * Check if request is JSON
     */
    public function isJson(): bool
    {
        return isset($_SERVER['CONTENT_TYPE']) && 
               str_contains($_SERVER['CONTENT_TYPE'], 'application/json');
    }
    
    /**
     * Get client IP address
     */
    public function ip(): string
    {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 
                   'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                $ip = explode(',', $_SERVER[$key])[0];
                if (filter_var($ip, FILTER_VALIDATE_IP, 
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    
    /**
     * Get user agent
     */
    public function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }
    
    /**
     * Get request URI
     */
    public function uri(): string
    {
        return $_SERVER['REQUEST_URI'] ?? '/';
    }
    
    /**
     * Get full URL
     */
    public function url(): string
    {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $this->uri();
        
        return "{$protocol}://{$host}{$uri}";
    }
}
