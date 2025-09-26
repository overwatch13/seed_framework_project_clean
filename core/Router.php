<?php
declare(strict_types=1);

namespace App\Core;

use Exception;

/**
 * Simple Router
 * 
 * Handles URL routing and dispatching to appropriate controllers.
 */
class Router
{
    private static array $routes = [];
    private static string $basePath = '';
    
    /**
     * Set the base path for routing
     */
    public static function setBasePath(string $basePath): void
    {
        self::$basePath = rtrim($basePath, '/');
    }
    
    /**
     * Add a GET route
     */
    public static function get(string $pattern, callable|string $handler): void
    {
        self::addRoute('GET', $pattern, $handler);
    }
    
    /**
     * Add a POST route
     */
    public static function post(string $pattern, callable|string $handler): void
    {
        self::addRoute('POST', $pattern, $handler);
    }
    
    /**
     * Add a PUT route
     */
    public static function put(string $pattern, callable|string $handler): void
    {
        self::addRoute('PUT', $pattern, $handler);
    }
    
    /**
     * Add a DELETE route
     */
    public static function delete(string $pattern, callable|string $handler): void
    {
        self::addRoute('DELETE', $pattern, $handler);
    }
    
    /**
     * Add a PATCH route
     */
    public static function patch(string $pattern, callable|string $handler): void
    {
        self::addRoute('PATCH', $pattern, $handler);
    }
    
    /**
     * Add a route for any HTTP method
     */
    public static function any(string $pattern, callable|string $handler): void
    {
        self::addRoute('*', $pattern, $handler);
    }
    
    /**
     * Add a route to the routes array
     */
    private static function addRoute(string $method, string $pattern, callable|string $handler): void
    {
        self::$routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }
    
    /**
     * Get all registered routes (for debugging)
     */
    public static function getRoutes(): array
    {
        return self::$routes;
    }
    
    /**
     * Dispatch the current request
     */
    public static function dispatch(): void
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Handle method override for forms (PUT, DELETE via POST)
        if ($requestMethod === 'POST' && isset($_POST['_method'])) {
            $requestMethod = strtoupper($_POST['_method']);
        }
        
        $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Remove base path from request URI
        if (self::$basePath && strpos($requestUri, self::$basePath) === 0) {
            $requestUri = substr($requestUri, strlen(self::$basePath));
        }
        
        $requestUri = $requestUri ?: '/';
        
        foreach (self::$routes as $route) {
            if (self::matchRoute($route, $requestMethod, $requestUri)) {
                self::callHandler($route['handler'], self::extractParams($route['pattern'], $requestUri));
                return;
            }
        }
        
        // No route found, return 404
        self::send404();
    }
    
    /**
     * Check if a route matches the current request
     */
    private static function matchRoute(array $route, string $method, string $uri): bool
    {
        // Check HTTP method
        if ($route['method'] !== '*' && $route['method'] !== $method) {
            return false;
        }
        
        // Convert route pattern to regex
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route['pattern']);
        $pattern = '#^' . $pattern . '$#';
        
        return (bool) preg_match($pattern, $uri);
    }
    
    /**
     * Extract parameters from URL
     */
    private static function extractParams(string $pattern, string $uri): array
    {
        $params = [];
        
        // Find parameter names in pattern
        preg_match_all('/\{([^}]+)\}/', $pattern, $paramNames);
        
        // Convert pattern to regex and extract values
        $regexPattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $pattern);
        $regexPattern = '#^' . $regexPattern . '$#';
        
        if (preg_match($regexPattern, $uri, $matches)) {
            array_shift($matches); // Remove full match
            
            foreach ($paramNames[1] as $index => $name) {
                $params[$name] = $matches[$index] ?? null;
            }
        }
        
        return $params;
    }
    
    /**
     * Call the route handler
     */
    private static function callHandler(callable|string $handler, array $params): void
    {
        try {
            if (is_callable($handler)) {
                call_user_func_array($handler, $params);
            } elseif (is_string($handler)) {
                self::callControllerAction($handler, $params);
            }
        } catch (Exception $e) {
            error_log('Router error: ' . $e->getMessage());
            self::send500();
        }
    }
    
    /**
     * Call controller action from string format "Controller@method"
     */
    private static function callControllerAction(string $handler, array $params): void
    {
        if (strpos($handler, '@') === false) {
            throw new Exception('Invalid handler format. Use "Controller@method"');
        }
        
        [$controllerName, $methodName] = explode('@', $handler, 2);
        
        $controllerClass = "App\\Controllers\\{$controllerName}";
        
        if (!class_exists($controllerClass)) {
            throw new Exception("Controller {$controllerClass} not found");
        }
        
        $controller = new $controllerClass();
        
        if (!method_exists($controller, $methodName)) {
            throw new Exception("Method {$methodName} not found in {$controllerClass}");
        }
        
        call_user_func_array([$controller, $methodName], $params);
    }
    
    /**
     * Send 404 Not Found response
     */
    private static function send404(): void
    {
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
        exit;
    }
    
    /**
     * Send 500 Internal Server Error response
     */
    private static function send500(): void
    {
        http_response_code(500);
        echo '<h1>500 - Internal Server Error</h1>';
        exit;
    }
    
    /**
     * Generate URL for a named route
     */
    public static function url(string $pattern, array $params = []): string
    {
        $url = $pattern;
        
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', (string) $value, $url);
        }
        
        return self::$basePath . $url;
    }
}
