<?php
declare(strict_types=1);

use App\Core\EnvLoader;

/**
 * Database Configuration
 * 
 * Uses environment variables for database connection settings.
 * Values are loaded from .env file or fallback to defaults.
 */
return [
    // Database connection settings
    'database' => [
        'host' => EnvLoader::get('DB_HOST', 'localhost'),
        'port' => EnvLoader::get('DB_PORT', 3306),
        'name' => EnvLoader::get('DB_NAME', 'your_database_name'),
        'username' => EnvLoader::get('DB_USERNAME', 'root'),
        'password' => EnvLoader::get('DB_PASSWORD', ''),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    ],
    
    // Connection pool settings
    'connection' => [
        'timeout' => 30,
        'retry_attempts' => 3,
        'retry_delay' => 1000 // milliseconds
    ]
];
