<?php
declare(strict_types=1);

use App\Core\EnvLoader;

/**
 * Application Configuration
 */
return [
    // Application settings
    'app' => [
        'name' => EnvLoader::get('APP_NAME', 'Your Application'),
        'env' => EnvLoader::get('APP_ENV', 'development'),
        'debug' => EnvLoader::get('APP_DEBUG', true),
        'url' => EnvLoader::get('APP_URL', 'http://localhost'),
        'timezone' => EnvLoader::get('APP_TIMEZONE', 'UTC'),
        'locale' => EnvLoader::get('APP_LOCALE', 'en'),
        'version' => '1.0.0'
    ],
    
    // Security settings
    'security' => [
        'session_lifetime' => (int) EnvLoader::get('SESSION_LIFETIME', 7200),
        'csrf_token_lifetime' => (int) EnvLoader::get('CSRF_TOKEN_LIFETIME', 3600),
        'password_min_length' => 8,
        'max_login_attempts' => 5,
        'lockout_duration' => 900 // 15 minutes
    ],
    
    // File upload settings
    'upload' => [
        'max_size' => (int) EnvLoader::get('MAX_UPLOAD_SIZE', 10485760), // 10MB
        'allowed_extensions' => explode(',', EnvLoader::get('ALLOWED_EXTENSIONS', 'jpg,jpeg,png,gif,pdf,doc,docx,txt')),
        'upload_path' => 'public/uploads'
    ],
    
    // Cache settings
    'cache' => [
        'driver' => EnvLoader::get('CACHE_DRIVER', 'file'),
        'ttl' => (int) EnvLoader::get('CACHE_TTL', 3600),
        'path' => 'cache'
    ],
    
    // Logging settings
    'logging' => [
        'level' => EnvLoader::get('LOG_LEVEL', 'debug'),
        'file' => EnvLoader::get('LOG_FILE', 'logs/app.log'),
        'max_files' => 5
    ],
    
    // Email settings (if needed)
    'mail' => [
        'host' => EnvLoader::get('MAIL_HOST', 'localhost'),
        'port' => (int) EnvLoader::get('MAIL_PORT', 587),
        'username' => EnvLoader::get('MAIL_USERNAME', ''),
        'password' => EnvLoader::get('MAIL_PASSWORD', ''),
        'encryption' => EnvLoader::get('MAIL_ENCRYPTION', 'tls'),
        'from_address' => EnvLoader::get('MAIL_FROM_ADDRESS', 'noreply@localhost'),
        'from_name' => EnvLoader::get('MAIL_FROM_NAME', 'Your Application')
    ]
];
