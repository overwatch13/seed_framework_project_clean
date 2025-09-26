<?php
echo "<h1>Test Page</h1>";
echo "<p>PHP is working correctly!</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Server time: " . date('Y-m-d H:i:s') . "</p>";

// Test if .env file exists
$envFile = dirname(__DIR__) . '/.env';
echo "<p>.env file exists: " . (file_exists($envFile) ? 'Yes' : 'No') . "</p>";

// Test basic includes
try {
    require_once dirname(__DIR__) . '/config/constants.php';
    echo "<p>Constants loaded successfully</p>";
    echo "<p>APP_ROOT: " . APP_ROOT . "</p>";
} catch (Exception $e) {
    echo "<p>Error loading constants: " . $e->getMessage() . "</p>";
}

?>
