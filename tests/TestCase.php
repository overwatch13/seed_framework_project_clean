<?php
declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use App\Core\Database;
use App\Core\Config;
use Exception;

/**
 * Base Test Case
 * 
 * Provides common functionality for all tests.
 */
abstract class TestCase extends BaseTestCase
{
    protected static bool $databaseSetup = false;

    /**
     * Setup before each test
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Only setup database if MySQL is available and properly configured
        try {
            if (!self::$databaseSetup && $this->shouldSetupDatabase()) {
                $this->setupTestDatabase();
                self::$databaseSetup = true;
            }
            
            if (self::$databaseSetup) {
                $this->refreshDatabase();
            }
        } catch (Exception $e) {
            // Skip database setup if not available
            error_log('Database setup skipped: ' . $e->getMessage());
        }
    }
    
    /**
     * Check if database should be setup
     */
    protected function shouldSetupDatabase(): bool
    {
        // Only setup database for database-related tests
        return strpos(get_class($this), 'Database') !== false || 
               strpos(get_class($this), 'Model') !== false;
    }

    /**
     * Setup test database
     */
    protected function setupTestDatabase(): void
    {
        $testDb = Config::get('database.database.name') . '_test';
        
        // Create test database if it doesn't exist
        $tempConfig = Config::get('database.database');
        $tempConfig['name'] = 'mysql'; // Connect to MySQL to create test DB
        
        Database::init($tempConfig);
        Database::execute("CREATE DATABASE IF NOT EXISTS `{$testDb}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        // Switch to test database
        $testConfig = Config::get('database.database');
        $testConfig['name'] = $testDb;
        Database::init($testConfig);
    }

    /**
     * Clean database before each test
     */
    protected function refreshDatabase(): void
    {
        // Get all tables
        $tables = Database::fetchAll("SHOW TABLES");
        
        if (!empty($tables)) {
            Database::execute("SET FOREIGN_KEY_CHECKS = 0");
            
            foreach ($tables as $table) {
                // Get the table name from the result (column name varies by database)
                $tableName = current($table);
                Database::execute("TRUNCATE TABLE `{$tableName}`");
            }
            
            Database::execute("SET FOREIGN_KEY_CHECKS = 1");
        }
    }

    /**
     * Run database migrations
     */
    protected function runMigrations(): void
    {
        $migrationManager = new \App\Database\MigrationManager();
        $migrationManager->runMigrations();
    }

    /**
     * Create a model instance with given attributes
     */
    protected function create(string $modelClass, array $attributes = []): object
    {
        $model = new $modelClass();
        
        foreach ($attributes as $key => $value) {
            $model->$key = $value;
        }
        
        $model->save();
        return $model;
    }

    /**
     * Assert JSON response
     */
    protected function assertJsonResponse(string $json, int $statusCode = 200): array
    {
        $data = json_decode($json, true);
        
        $this->assertIsArray($data, 'Response is not valid JSON');
        
        if (isset($data['status'])) {
            $this->assertEquals($statusCode, $data['status']);
        }
        
        return $data;
    }

    /**
     * Assert validation error response
     */
    protected function assertValidationError(string $json, string $field = null): array
    {
        $data = $this->assertJsonResponse($json, 422);
        
        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('errors', $data);
        
        if ($field) {
            $this->assertArrayHasKey($field, $data['errors']);
        }
        
        return $data;
    }

    /**
     * Create test user
     */
    protected function createUser(array $attributes = []): object
    {
        $defaultAttributes = [
            'email' => 'test@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'first_name' => 'John',
            'last_name' => 'Doe',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create(\App\Models\User::class, array_merge($defaultAttributes, $attributes));
    }

    /**
     * Cleanup after each test
     */
    protected function tearDown(): void
    {
        parent::tearDown();
        
        // Clear any session data
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
