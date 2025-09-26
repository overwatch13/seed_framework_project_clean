<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Rate Limiting Middleware
 * 
 * Implements basic rate limiting to prevent abuse.
 */
class RateLimitMiddleware implements MiddlewareInterface
{
    private int $maxRequests;
    private int $timeWindow; // in seconds
    private string $storageFile;

    public function __construct(int $maxRequests = 100, int $timeWindow = 3600)
    {
        $this->maxRequests = $maxRequests;
        $this->timeWindow = $timeWindow;
        $this->storageFile = __DIR__ . '/../../logs/rate_limits.json';
    }

    public function handle(callable $next)
    {
        $clientIp = $this->getClientIp();
        
        if ($this->isRateLimited($clientIp)) {
            http_response_code(429);
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Too Many Requests',
                'message' => 'Rate limit exceeded. Please try again later.'
            ]);
            exit();
        }

        $this->recordRequest($clientIp);
        return $next();
    }

    private function getClientIp(): string
    {
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        }
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    private function isRateLimited(string $clientIp): bool
    {
        $data = $this->loadRateLimitData();
        $now = time();
        
        if (!isset($data[$clientIp])) {
            return false;
        }
        
        $clientData = $data[$clientIp];
        $windowStart = $now - $this->timeWindow;
        
        // Count requests in current time window
        $requestCount = 0;
        foreach ($clientData as $timestamp) {
            if ($timestamp > $windowStart) {
                $requestCount++;
            }
        }
        
        return $requestCount >= $this->maxRequests;
    }

    private function recordRequest(string $clientIp): void
    {
        $data = $this->loadRateLimitData();
        $now = time();
        $windowStart = $now - $this->timeWindow;
        
        // Initialize client data if not exists
        if (!isset($data[$clientIp])) {
            $data[$clientIp] = [];
        }
        
        // Clean old entries and add new request
        $data[$clientIp] = array_filter($data[$clientIp], fn($time) => $time > $windowStart);
        $data[$clientIp][] = $now;
        
        // Clean up old clients to prevent file from growing too large
        foreach ($data as $ip => $requests) {
            if (empty($requests) || max($requests) < $windowStart) {
                unset($data[$ip]);
            }
        }
        
        $this->saveRateLimitData($data);
    }

    private function loadRateLimitData(): array
    {
        if (!file_exists($this->storageFile)) {
            return [];
        }
        
        $content = file_get_contents($this->storageFile);
        return $content ? json_decode($content, true) ?: [] : [];
    }

    private function saveRateLimitData(array $data): void
    {
        $dir = dirname($this->storageFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        file_put_contents($this->storageFile, json_encode($data));
    }
}
