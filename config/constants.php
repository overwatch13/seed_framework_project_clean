<?php
declare(strict_types=1);

/**
 * Application Constants
 */

// Application root directory
define('APP_ROOT', dirname(__DIR__));

// Paths
define('APP_PATH', APP_ROOT . '/app');
define('CORE_PATH', APP_ROOT . '/core');
define('CONFIG_PATH', APP_ROOT . '/config');
define('PUBLIC_PATH', APP_ROOT . '/public');
define('VIEWS_PATH', APP_PATH . '/Views');
define('MODELS_PATH', APP_PATH . '/Models');
define('CONTROLLERS_PATH', APP_PATH . '/Controllers');
define('SERVICES_PATH', APP_PATH . '/Services');
define('DATABASE_PATH', APP_ROOT . '/database');
define('MIGRATIONS_PATH', DATABASE_PATH . '/migrations');
define('SEEDERS_PATH', DATABASE_PATH . '/seeders');
define('LOGS_PATH', APP_ROOT . '/logs');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

// URLs
define('BASE_URL', rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'));
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');

// Database
define('DB_PREFIX', $_ENV['DB_PREFIX'] ?? '');

// Security
define('ENCRYPTION_KEY', $_ENV['ENCRYPTION_KEY'] ?? 'your-secret-key-here');
define('JWT_SECRET', $_ENV['JWT_SECRET'] ?? 'your-jwt-secret-here');

// Application
define('APP_VERSION', '1.0.0');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN));

// Pagination
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// File uploads
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_UPLOAD_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'application/pdf']);

// Session
define('SESSION_NAME', 'app_session');
define('SESSION_LIFETIME', 7200); // 2 hours

// Time format
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DATE_FORMAT', 'Y-m-d');
define('TIME_FORMAT', 'H:i:s');
