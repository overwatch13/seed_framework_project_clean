<?php
declare(strict_types=1);

namespace App\Core\Cache;

/**
 * File Cache System
 * 
 * Simple file-based caching implementation.
 */
class FileCache
{
    private string $cacheDir;
    private int $defaultTtl;

    public function __construct(string $cacheDir = null, int $defaultTtl = 3600)
    {
        $this->cacheDir = $cacheDir ?? __DIR__ . '/../../cache';
        $this->defaultTtl = $defaultTtl;
        
        $this->ensureCacheDirectory();
    }

    /**
     * Store an item in the cache
     */
    public function put(string $key, $value, ?int $ttl = null): bool
    {
        $ttl = $ttl ?? $this->defaultTtl;
        $filename = $this->getFilename($key);
        $expiry = time() + $ttl;
        
        $data = [
            'expiry' => $expiry,
            'value' => $value
        ];
        
        return file_put_contents($filename, serialize($data)) !== false;
    }

    /**
     * Retrieve an item from the cache
     */
    public function get(string $key, $default = null)
    {
        $filename = $this->getFilename($key);
        
        if (!file_exists($filename)) {
            return $default;
        }
        
        $content = file_get_contents($filename);
        if ($content === false) {
            return $default;
        }
        
        $data = unserialize($content);
        if (!$data || !is_array($data)) {
            return $default;
        }
        
        // Check if expired
        if (time() > $data['expiry']) {
            $this->forget($key);
            return $default;
        }
        
        return $data['value'];
    }

    /**
     * Check if item exists in cache
     */
    public function has(string $key): bool
    {
        return $this->get($key) !== null;
    }

    /**
     * Remove an item from the cache
     */
    public function forget(string $key): bool
    {
        $filename = $this->getFilename($key);
        
        if (file_exists($filename)) {
            return unlink($filename);
        }
        
        return true;
    }

    /**
     * Clear all cached items
     */
    public function flush(): bool
    {
        $files = glob($this->cacheDir . '/*.cache');
        
        foreach ($files as $file) {
            if (!unlink($file)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get or store an item
     */
    public function remember(string $key, callable $callback, ?int $ttl = null)
    {
        $value = $this->get($key);
        
        if ($value !== null) {
            return $value;
        }
        
        $value = $callback();
        $this->put($key, $value, $ttl);
        
        return $value;
    }

    /**
     * Increment a cached value
     */
    public function increment(string $key, int $amount = 1): int
    {
        $value = (int)$this->get($key, 0);
        $newValue = $value + $amount;
        $this->put($key, $newValue);
        
        return $newValue;
    }

    /**
     * Decrement a cached value
     */
    public function decrement(string $key, int $amount = 1): int
    {
        return $this->increment($key, -$amount);
    }

    /**
     * Clean expired cache files
     */
    public function cleanExpired(): int
    {
        $files = glob($this->cacheDir . '/*.cache');
        $cleaned = 0;
        
        foreach ($files as $file) {
            $content = file_get_contents($file);
            if ($content === false) continue;
            
            $data = unserialize($content);
            if (!$data || !is_array($data)) continue;
            
            if (time() > $data['expiry']) {
                unlink($file);
                $cleaned++;
            }
        }
        
        return $cleaned;
    }

    /**
     * Get cache statistics
     */
    public function getStats(): array
    {
        $files = glob($this->cacheDir . '/*.cache');
        $totalSize = 0;
        $expiredCount = 0;
        
        foreach ($files as $file) {
            $totalSize += filesize($file);
            
            $content = file_get_contents($file);
            if ($content !== false) {
                $data = unserialize($content);
                if (is_array($data) && time() > $data['expiry']) {
                    $expiredCount++;
                }
            }
        }
        
        return [
            'total_files' => count($files),
            'total_size' => $totalSize,
            'expired_count' => $expiredCount
        ];
    }

    /**
     * Get cache filename for a key
     */
    private function getFilename(string $key): string
    {
        $hash = hash('sha256', $key);
        return $this->cacheDir . '/' . $hash . '.cache';
    }

    /**
     * Ensure cache directory exists
     */
    private function ensureCacheDirectory(): void
    {
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    /**
     * Static instance for global access
     */
    private static ?FileCache $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance;
    }
}
