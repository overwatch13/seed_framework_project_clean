<?php
declare(strict_types=1);

namespace Tests\Unit;

use Tests\TestCase;
use App\Core\Database;

class DatabaseTest extends TestCase
{
    public function testDatabaseConnection(): void
    {
        $instance = Database::getInstance();
        $this->assertInstanceOf(Database::class, $instance);
    }

    public function testDatabaseSingleton(): void
    {
        $instance1 = Database::getInstance();
        $instance2 = Database::getInstance();
        
        $this->assertSame($instance1, $instance2);
    }

    public function testDatabaseFetchOne(): void
    {
        // Test basic query
        $result = Database::fetchOne("SELECT 1 as test");
        $this->assertEquals(['test' => 1], $result);
    }

    public function testDatabaseFetchAll(): void
    {
        // Test fetchAll
        $results = Database::fetchAll("SELECT 1 as test UNION SELECT 2 as test");
        $this->assertCount(2, $results);
        $this->assertEquals(['test' => 1], $results[0]);
        $this->assertEquals(['test' => 2], $results[1]);
    }

    public function testDatabaseExecute(): void
    {
        // Create a temporary table for testing
        $sql = "CREATE TEMPORARY TABLE test_table (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50))";
        $result = Database::execute($sql);
        $this->assertInstanceOf(\PDOStatement::class, $result);
        
        // Insert test data
        $insertSql = "INSERT INTO test_table (name) VALUES (?)";
        $result = Database::execute($insertSql, ['test_name']);
        $this->assertInstanceOf(\PDOStatement::class, $result);
        
        // Verify data was inserted
        $data = Database::fetchOne("SELECT * FROM test_table WHERE name = ?", ['test_name']);
        $this->assertEquals('test_name', $data['name']);
    }
}
