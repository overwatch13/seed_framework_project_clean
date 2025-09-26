<?php

return [
    'default' => 'file',
    
    'stores' => [
        'file' => [
            'driver' => 'file',
            'path' => __DIR__ . '/../cache',
            'default_ttl' => 3600, // 1 hour
        ],
        
        // Redis cache (if needed in future)
        /*
        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'default_ttl' => 3600,
        ],
        */
    ],
    
    'prefix' => $_ENV['CACHE_PREFIX'] ?? 'mvc_cache',
    
    // Cleanup settings
    'cleanup' => [
        'probability' => 1,  // 1 in X chance of running cleanup
        'divisor' => 100,    // X divisor for cleanup probability
    ],
];
