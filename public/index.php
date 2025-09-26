<?php
declare(strict_types=1);

/**
 * Application Bootstrap
 * 
 * Main entry point for the application.
 * Handles autoloading, configuration, routing, and request dispatching.
 */

// Load constants first
require_once dirname(__DIR__) . '/config/constants.php';

// Load environment variables
require_once APP_ROOT . '/core/EnvLoader.php';
App\Core\EnvLoader::load(APP_ROOT . '/.env');

// Register autoloader - Support both Composer and custom autoloader
if (file_exists(APP_ROOT . '/vendor/autoload.php')) {
    // Use Composer autoloader if available
    require_once APP_ROOT . '/vendor/autoload.php';
} else {
    // Fall back to custom autoloader
    require_once APP_ROOT . '/core/Autoloader.php';
    App\Core\Autoloader::register();
    App\Core\Autoloader::addNamespace('App\\', APP_ROOT . '/app/');
    App\Core\Autoloader::addNamespace('App\\Core\\', APP_ROOT . '/core/');
    App\Core\Autoloader::addNamespace('App\\Database\\', APP_ROOT . '/database/');
}

// Initialize error reporting based on environment
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// Load configuration
$dbConfig = require APP_ROOT . '/config/database.php';
$appConfig = require APP_ROOT . '/config/app.php';

// Initialize database
use App\Core\Database;
try {
    Database::init($dbConfig['database']);
    echo "<!-- Database initialized successfully -->\n";
} catch (Exception $e) {
    echo "<!-- Database initialization failed: " . htmlspecialchars($e->getMessage()) . " -->\n";
    // Continue without database for now
}

// Start session
session_start();

// Set up routing
use App\Core\Router;

// Define your routes here
// Load routes
require_once APP_ROOT . '/routes/web.php';

// Add debug info to see registered routes
if (APP_DEBUG) {
    echo "<!-- Routes registered: " . count(\App\Core\Router::getRoutes()) . " -->\n";
}

// Dispatch request
try {
    echo "<!-- Attempting to dispatch request for: " . htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/') . " -->\n";
    Router::dispatch();
} catch (Exception $e) {
    echo "<!-- Router Exception: " . htmlspecialchars($e->getMessage()) . " -->\n";
    if (APP_DEBUG) {
        echo '<h1>Application Error</h1>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        http_response_code(500);
        echo '<h1>Internal Server Error</h1>';
        echo '<p>Something went wrong. Please try again later.</p>';
    }
    
    // Log the error
    error_log('Application Error: ' . $e->getMessage());
}
