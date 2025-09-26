#!/usr/bin/env php
<?php
/**
 * Command Line Migration Tool
 * 
 * Usage:
 *   php migrate.php status           - Show migration status
 *   php migrate.php run              - Run pending migrations
 *   php migrate.php rollback         - Rollback last batch
 *   php migrate.php create <name>    - Create new migration
 *   php migrate.php seed             - Run seeders
 */

// Load dependencies
require_once __DIR__ . '/core/EnvLoader.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/database/MigrationManager.php';

// Load environment variables
App\Core\EnvLoader::load(__DIR__ . '/.env');

use App\Core\Database;
use App\Database\MigrationManager;

// Initialize database
Database::init([
    'host' => $_ENV['DB_HOST'],
    'port' => (int)$_ENV['DB_PORT'],
    'name' => $_ENV['DB_NAME'],
    'username' => $_ENV['DB_USERNAME'],
    'password' => $_ENV['DB_PASSWORD'],
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
]);

function showUsage(): void
{
    echo "PHP MVC Framework - Migration Tool\n\n";
    echo "Usage:\n";
    echo "  php migrate.php status              Show migration status\n";
    echo "  php migrate.php run                 Run pending migrations\n";
    echo "  php migrate.php rollback            Rollback last batch\n";
    echo "  php migrate.php create <name>       Create new migration\n";
    echo "  php migrate.php seed                Run seeders\n";
    echo "\n";
    echo "Examples:\n";
    echo "  php migrate.php create create_posts_table\n";
    echo "  php migrate.php create add_index_to_users\n";
    echo "\n";
}

function formatMigrationStatus(array $migrations): void
{
    if (empty($migrations)) {
        echo "No migrations found.\n";
        return;
    }

    $maxLength = max(array_map(fn($m) => strlen($m['name']), $migrations));
    $format = "| %-{$maxLength}s | %-10s | %-5s | %-19s |\n";

    echo str_repeat('-', $maxLength + 45) . "\n";
    printf($format, 'Migration', 'Status', 'Batch', 'Executed At');
    echo str_repeat('-', $maxLength + 45) . "\n";

    foreach ($migrations as $migration) {
        $status = $migration['executed'] ? 'Executed' : 'Pending';
        $batch = $migration['batch'] ?? '-';
        $executedAt = $migration['executed_at'] ?? '-';

        printf($format, $migration['name'], $status, $batch, $executedAt);
    }

    echo str_repeat('-', $maxLength + 45) . "\n";
    echo "Total: " . count($migrations) . " migrations\n";
}

try {
    $manager = new MigrationManager();
    $command = $argv[1] ?? '';

    switch ($command) {
        case 'status':
            echo "Migration Status:\n\n";
            $migrations = $manager->getMigrationStatus();
            formatMigrationStatus($migrations);
            break;

        case 'run':
            echo "Running migrations...\n\n";
            $result = $manager->runMigrations();
            if ($result) {
                echo "\nMigrations completed successfully!\n";
            } else {
                echo "No pending migrations to run.\n";
            }
            break;

        case 'rollback':
            echo "Rolling back last batch...\n\n";
            $result = $manager->rollbackLastBatch();
            if ($result) {
                echo "\nRollback completed successfully!\n";
            } else {
                echo "No migrations to rollback.\n";
            }
            break;

        case 'create':
            $migrationName = $argv[2] ?? null;
            if (!$migrationName) {
                echo "Error: Migration name is required.\n";
                echo "Usage: php migrate.php create <name>\n";
                exit(1);
            }

            echo "Creating migration: $migrationName\n";
            $filename = $manager->createMigration($migrationName);
            echo "Created: database/migrations/$filename\n";
            break;

        case 'seed':
            echo "Running seeders...\n\n";
            $manager->runSeeders();
            echo "\nSeeders completed successfully!\n";
            break;

        case 'help':
        case '-h':
        case '--help':
            showUsage();
            break;

        default:
            echo "Error: Unknown command '$command'\n\n";
            showUsage();
            exit(1);
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
