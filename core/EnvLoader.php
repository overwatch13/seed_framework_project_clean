<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Environment Variables Loader
 * 
 * Simple .env file parser for loading environment variables.
 */
class EnvLoader
{
    private static array $env = [];
    
    /**
     * Load environment variables from .env file
     */
    public static function load(string $envFile): void
    {
        if (!file_exists($envFile)) {
            return;
        }
        
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments and empty lines
            if (strpos($line, '#') === 0 || strpos($line, '=') === false) {
                continue;
            }
            
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            if (preg_match('/^["\'].*["\']$/', $value)) {
                $value = substr($value, 1, -1);
            }
            
            self::$env[$key] = $value;
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
    
    /**
     * Get environment variable value
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return self::$env[$key] ?? $_ENV[$key] ?? getenv($key) ?: $default;
    }
    
    /**
     * Set environment variable
     */
    public static function set(string $key, mixed $value): void
    {
        self::$env[$key] = $value;
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
    
    /**
     * Check if environment variable exists
     */
    public static function has(string $key): bool
    {
        return isset(self::$env[$key]) || isset($_ENV[$key]) || getenv($key) !== false;
    }
    
    /**
     * Get all environment variables
     */
    public static function all(): array
    {
        return array_merge($_ENV, self::$env);
    }
}
