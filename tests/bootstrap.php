<?php

// Set the root path
define('ROOT_PATH', dirname(__DIR__));

// Try to load composer autoloader first
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    // Fallback to manual autoloading
    echo "Warning: Composer autoloader not found. Run 'composer install' first.\n";
}

// Load environment variables
require_once ROOT_PATH . '/core/EnvLoader.php';
App\Core\EnvLoader::load(ROOT_PATH . '/.env');

// Setup autoloader
require_once ROOT_PATH . '/core/Autoloader.php';
App\Core\Autoloader::register();

// Register namespaces
App\Core\Autoloader::addNamespace('App\\Core', ROOT_PATH . '/core');
App\Core\Autoloader::addNamespace('App\\Controllers', ROOT_PATH . '/app/Controllers');
App\Core\Autoloader::addNamespace('App\\Models', ROOT_PATH . '/app/Models');
App\Core\Autoloader::addNamespace('App\\Services', ROOT_PATH . '/app/Services');
App\Core\Autoloader::addNamespace('App\\Middleware', ROOT_PATH . '/app/Middleware');
App\Core\Autoloader::addNamespace('App\\Commands', ROOT_PATH . '/app/Commands');
App\Core\Autoloader::addNamespace('App\\Database', ROOT_PATH . '/database');
App\Core\Autoloader::addNamespace('Tests', ROOT_PATH . '/tests');

use App\Core\Database;
use App\Core\Config;

// Load configuration
Config::load(ROOT_PATH . '/config');

// Initialize test database
$dbConfig = Config::get('database.database'); // Get the nested database config
$testDbConfig = $dbConfig;
$testDbConfig['name'] = $testDbConfig['name'] . '_test';

Database::init($testDbConfig);

// Set up test environment
$_ENV['APP_ENV'] = 'testing';
$_ENV['APP_DEBUG'] = 'true';
