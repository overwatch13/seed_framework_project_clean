<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Simple Autoloader
 * 
 * PSR-4 compliant autoloader for the application.
 */
class Autoloader
{
    private static array $prefixes = [];
    
    /**
     * Register the autoloader
     */
    public static function register(): void
    {
        spl_autoload_register([self::class, 'loadClass']);
    }
    
    /**
     * Add namespace prefix
     */
    public static function addNamespace(string $prefix, string $baseDir): void
    {
        $prefix = trim($prefix, '\\') . '\\';
        $baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        
        if (!isset(self::$prefixes[$prefix])) {
            self::$prefixes[$prefix] = [];
        }
        
        array_push(self::$prefixes[$prefix], $baseDir);
    }
    
    /**
     * Load class file
     */
    public static function loadClass(string $class): void
    {
        $prefix = $class;
        
        while (false !== $pos = strrpos($prefix, '\\')) {
            $prefix = substr($class, 0, $pos + 1);
            $relativeClass = substr($class, $pos + 1);
            
            $mappedFile = self::loadMappedFile($prefix, $relativeClass);
            if ($mappedFile) {
                return;
            }
            
            $prefix = rtrim($prefix, '\\');
        }
    }
    
    /**
     * Load mapped file for a namespace prefix and relative class
     */
    private static function loadMappedFile(string $prefix, string $relativeClass): bool
    {
        if (!isset(self::$prefixes[$prefix])) {
            return false;
        }
        
        foreach (self::$prefixes[$prefix] as $baseDir) {
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            
            if (self::requireFile($file)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Require file if it exists
     */
    private static function requireFile(string $file): bool
    {
        if (file_exists($file)) {
            require $file;
            return true;
        }
        
        return false;
    }
}
