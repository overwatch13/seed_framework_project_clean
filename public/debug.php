<?php
// Very basic test to see if PHP and paths work
echo "<!DOCTYPE html><html><head><title>Framework Test</title></head><body>";
echo "<h1>PHP MVC Framework - Basic Test</h1>";

try {
    // Test 1: Basic PHP
    echo "<p>✓ PHP is working (version " . phpversion() . ")</p>";
    
    // Test 2: File paths
    $appRoot = dirname(__DIR__);
    echo "<p>✓ App root: $appRoot</p>";
    
    // Test 3: .env file
    if (file_exists($appRoot . '/.env')) {
        echo "<p>✓ .env file found</p>";
    } else {
        echo "<p>✗ .env file not found</p>";
    }
    
    // Test 4: Config files
    if (file_exists($appRoot . '/config/constants.php')) {
        echo "<p>✓ Constants config found</p>";
        require_once $appRoot . '/config/constants.php';
        echo "<p>✓ Constants loaded successfully</p>";
    } else {
        echo "<p>✗ Constants config not found</p>";
    }
    
    // Test 5: Core files
    if (file_exists($appRoot . '/core/EnvLoader.php')) {
        echo "<p>✓ EnvLoader found</p>";
    } else {
        echo "<p>✗ EnvLoader not found</p>";
    }
    
    echo "<h2>Ready to test full framework</h2>";
    echo "<p><a href='/'>Go to main application</a></p>";
    
} catch (Exception $e) {
    echo "<p>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}

echo "</body></html>";
?>
