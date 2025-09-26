<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Configuration Manager
 * 
 * Centralized configuration management with dot notation support.
 */
class Config
{
    private static array $config = [];
    private static bool $loaded = false;

    /**
     * Load configuration from files
     */
    public static function load(string $configPath): void
    {
        if (self::$loaded) {
            return;
        }

        $configFiles = glob($configPath . '/*.php');
        
        foreach ($configFiles as $file) {
            $key = basename($file, '.php');
            $data = require $file;
            
            if (is_array($data)) {
                self::$config[$key] = $data;
            }
        }

        self::$loaded = true;
    }

    /**
     * Get a configuration value using dot notation
     */
    public static function get(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Set a configuration value using dot notation
     */
    public static function set(string $key, $value): void
    {
        $keys = explode('.', $key);
        $config = &self::$config;

        foreach ($keys as $i => $segment) {
            if ($i === count($keys) - 1) {
                $config[$segment] = $value;
            } else {
                if (!isset($config[$segment]) || !is_array($config[$segment])) {
                    $config[$segment] = [];
                }
                $config = &$config[$segment];
            }
        }
    }

    /**
     * Check if configuration key exists
     */
    public static function has(string $key): bool
    {
        return self::get($key) !== null;
    }

    /**
     * Get all configuration
     */
    public static function all(): array
    {
        return self::$config;
    }

    /**
     * Merge configuration array
     */
    public static function merge(array $config): void
    {
        self::$config = array_merge_recursive(self::$config, $config);
    }

    /**
     * Clear all configuration
     */
    public static function flush(): void
    {
        self::$config = [];
        self::$loaded = false;
    }
}
