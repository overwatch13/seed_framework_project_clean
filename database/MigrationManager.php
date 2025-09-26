<?php

namespace App\Database;

use App\Core\Database;
use Exception;
use PDO;

/**
 * Migration Manager
 * 
 * Handles database schema migrations, rollbacks, and seeders
 */
class MigrationManager
{
    private Database $db;
    private string $migrationPath;
    private string $seederPath;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->migrationPath = __DIR__ . '/migrations/';
        $this->seederPath = __DIR__ . '/seeders/';
        
        $this->ensureMigrationTable();
    }

    /**
     * Ensure the migrations table exists
     */
    private function ensureMigrationTable(): void
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                migration VARCHAR(255) NOT NULL,
                batch INT NOT NULL,
                executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_migration (migration)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->execute($sql);
    }

    /**
     * Get migration status
     */
    public function getMigrationStatus(): array
    {
        // Get all migration files
        $migrationFiles = [];
        if (is_dir($this->migrationPath)) {
            $files = scandir($this->migrationPath);
            foreach ($files as $file) {
                if (str_ends_with($file, '.php')) {
                    $migrationFiles[] = pathinfo($file, PATHINFO_FILENAME);
                }
            }
        }
        sort($migrationFiles);

        // Get executed migrations
        $executedMigrations = $this->db->fetchAll(
            "SELECT migration, batch, executed_at FROM migrations ORDER BY migration"
        );

        $executedMap = [];
        foreach ($executedMigrations as $executed) {
            $executedMap[$executed['migration']] = $executed;
        }

        // Combine information
        $status = [];
        foreach ($migrationFiles as $migration) {
            $status[] = [
                'name' => $migration,
                'executed' => isset($executedMap[$migration]),
                'batch' => $executedMap[$migration]['batch'] ?? null,
                'executed_at' => $executedMap[$migration]['executed_at'] ?? null
            ];
        }

        return $status;
    }

    /**
     * Run pending migrations
     */
    public function runMigrations(): bool
    {
        $pendingMigrations = $this->getPendingMigrations();
        
        if (empty($pendingMigrations)) {
            return false;
        }

        $batch = $this->getNextBatch();
        
        foreach ($pendingMigrations as $migration) {
            echo "Migrating: $migration\n";
            
            try {
                $this->executeMigration($migration, 'up');
                $this->recordMigration($migration, $batch);
                echo "Migrated: $migration\n";
            } catch (Exception $e) {
                echo "Migration failed: $migration - " . $e->getMessage() . "\n";
                throw $e;
            }
        }

        return true;
    }

    /**
     * Rollback the last batch of migrations
     */
    public function rollbackLastBatch(): bool
    {
        $lastBatch = $this->getLastBatch();
        
        if ($lastBatch === null) {
            return false;
        }

        $migrations = $this->db->fetchAll(
            "SELECT migration FROM migrations WHERE batch = ? ORDER BY migration DESC",
            [$lastBatch]
        );

        foreach ($migrations as $migration) {
            $migrationName = $migration['migration'];
            echo "Rolling back: $migrationName\n";
            
            try {
                $this->executeMigration($migrationName, 'down');
                $this->removeMigrationRecord($migrationName);
                echo "Rolled back: $migrationName\n";
            } catch (Exception $e) {
                echo "Rollback failed: $migrationName - " . $e->getMessage() . "\n";
                throw $e;
            }
        }

        return true;
    }

    /**
     * Run all seeders
     */
    public function runSeeders(): void
    {
        if (!is_dir($this->seederPath)) {
            echo "Seeder directory not found: {$this->seederPath}\n";
            return;
        }

        $seederFiles = array_filter(
            scandir($this->seederPath),
            fn($file) => str_ends_with($file, '.php')
        );

        sort($seederFiles);

        foreach ($seederFiles as $seederFile) {
            $seederName = pathinfo($seederFile, PATHINFO_FILENAME);
            echo "Seeding: $seederName\n";
            
            try {
                require_once $this->seederPath . $seederFile;
                
                $className = $this->getSeederClassName($seederName);
                if (class_exists($className)) {
                    $seeder = new $className($this->db);
                    $seeder->run();
                    echo "Seeded: $seederName\n";
                } else {
                    echo "Seeder class not found: $className\n";
                }
            } catch (Exception $e) {
                echo "Seeder failed: $seederName - " . $e->getMessage() . "\n";
                throw $e;
            }
        }
    }

    /**
     * Create a new migration file
     */
    public function createMigration(string $name): string
    {
        if (!is_dir($this->migrationPath)) {
            mkdir($this->migrationPath, 0755, true);
        }

        $timestamp = date('Y_m_d_His');
        $className = $this->getMigrationClassName($name);
        $filename = "{$timestamp}_{$name}.php";
        $filepath = $this->migrationPath . $filename;

        $template = $this->getMigrationTemplate($className);
        
        if (file_put_contents($filepath, $template) === false) {
            throw new Exception("Could not create migration file: $filepath");
        }

        return $filename;
    }

    /**
     * Get pending migrations
     */
    private function getPendingMigrations(): array
    {
        $allMigrations = [];
        if (is_dir($this->migrationPath)) {
            $files = scandir($this->migrationPath);
            foreach ($files as $file) {
                if (str_ends_with($file, '.php')) {
                    $allMigrations[] = pathinfo($file, PATHINFO_FILENAME);
                }
            }
        }
        sort($allMigrations);

        $executedMigrations = array_column(
            $this->db->fetchAll("SELECT migration FROM migrations"),
            'migration'
        );

        return array_diff($allMigrations, $executedMigrations);
    }

    /**
     * Execute a migration
     */
    private function executeMigration(string $migration, string $direction): void
    {
        $filepath = $this->migrationPath . $migration . '.php';
        
        if (!file_exists($filepath)) {
            throw new Exception("Migration file not found: $filepath");
        }

        require_once $filepath;
        
        $className = $this->getMigrationClassName($migration);
        
        if (!class_exists($className)) {
            throw new Exception("Migration class not found: $className");
        }

        $migrationInstance = new $className($this->db);
        
        if ($direction === 'up' && method_exists($migrationInstance, 'up')) {
            $migrationInstance->up();
        } elseif ($direction === 'down' && method_exists($migrationInstance, 'down')) {
            $migrationInstance->down();
        } else {
            throw new Exception("Method '{$direction}' not found in migration: $className");
        }
    }

    /**
     * Record migration execution
     */
    private function recordMigration(string $migration, int $batch): void
    {
        $this->db->execute(
            "INSERT INTO migrations (migration, batch) VALUES (?, ?)",
            [$migration, $batch]
        );
    }

    /**
     * Remove migration record
     */
    private function removeMigrationRecord(string $migration): void
    {
        $this->db->execute(
            "DELETE FROM migrations WHERE migration = ?",
            [$migration]
        );
    }

    /**
     * Get the next batch number
     */
    private function getNextBatch(): int
    {
        $result = $this->db->fetchOne("SELECT MAX(batch) as max_batch FROM migrations");
        return ($result['max_batch'] ?? 0) + 1;
    }

    /**
     * Get the last batch number
     */
    private function getLastBatch(): ?int
    {
        $result = $this->db->fetchOne("SELECT MAX(batch) as max_batch FROM migrations");
        return $result['max_batch'] ?: null;
    }

    /**
     * Get migration class name from filename
     */
    private function getMigrationClassName(string $filename): string
    {
        // Remove timestamp prefix if present
        $name = preg_replace('/^\d{4}_\d{2}_\d{2}_\d{6}_/', '', $filename);
        
        // Convert snake_case to PascalCase
        $parts = explode('_', $name);
        $className = implode('', array_map('ucfirst', $parts));
        
        return $className;
    }

    /**
     * Get seeder class name from filename
     */
    private function getSeederClassName(string $filename): string
    {
        // Convert snake_case to PascalCase and add Seeder suffix
        $parts = explode('_', pathinfo($filename, PATHINFO_FILENAME));
        $className = implode('', array_map('ucfirst', $parts));
        
        if (!str_ends_with($className, 'Seeder')) {
            $className .= 'Seeder';
        }
        
        return $className;
    }

    /**
     * Get migration template
     */
    private function getMigrationTemplate(string $className): string
    {
        return "<?php

/**
 * Migration: $className
 * Created: " . date('Y-m-d H:i:s') . "
 */
class $className
{
    private \$db;

    public function __construct(\$db)
    {
        \$this->db = \$db;
    }

    /**
     * Run the migration
     */
    public function up(): void
    {
        // Example: Create table
        /*
        \$sql = \"
            CREATE TABLE example_table (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        \";
        
        \$this->db->execute(\$sql);
        */
        
        // TODO: Add your migration logic here
        throw new Exception('Migration up() method not implemented');
    }

    /**
     * Reverse the migration
     */
    public function down(): void
    {
        // Example: Drop table
        // \$this->db->execute('DROP TABLE IF EXISTS example_table');
        
        // TODO: Add your rollback logic here
        throw new Exception('Migration down() method not implemented');
    }
}
";
    }
}
