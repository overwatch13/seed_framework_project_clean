<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;
use App\Database\MigrationManager;
use Exception;

class SetupController extends BaseController
{
    public function index()
    {
        // Debug: Ensure we're sending HTML
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=UTF-8');
        }
        
        $data = [
            'title' => 'Database Setup',
            'connectionTest' => '',
            'migrationStatus' => '',
            'message' => '',
            'csrf_token' => $this->generateCsrfToken()
        ];

        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();
            $action = $_POST['action'] ?? '';

            switch ($action) {
                case 'test_connection':
                    $data['connectionTest'] = $this->testConnection();
                    break;
                case 'run_migrations':
                    $data['message'] = $this->runMigrations();
                    $data['migrationStatus'] = $this->getMigrationStatus();
                    break;
                case 'seed_data':
                    $data['message'] = $this->seedData();
                    break;
                case 'create_database':
                    $data['message'] = $this->createDatabase();
                    break;
            }
        }

        // Always get migration status
        $data['migrationStatus'] = $this->getMigrationStatus();

        $this->render('setup/index', $data);
    }

    private function testConnection(): string
    {
        try {
            Database::init($this->getDatabaseConfig());
            $result = Database::fetchOne("SELECT 'Connection successful!' as status, VERSION() as mysql_version, DATABASE() as current_db");
            
            return "
                <div class='alert alert-success'>
                    <h4>✅ Database Connection Successful</h4>
                    <p><strong>Status:</strong> {$result['status']}</p>
                    <p><strong>MySQL Version:</strong> {$result['mysql_version']}</p>
                    <p><strong>Current Database:</strong> " . ($result['current_db'] ?: 'None selected') . "</p>
                </div>
            ";
        } catch (Exception $e) {
            return "
                <div class='alert alert-danger'>
                    <h4>❌ Connection Failed</h4>
                    <p>Error: " . htmlspecialchars($e->getMessage()) . "</p>
                    <p>Please check your database configuration in the .env file.</p>
                </div>
            ";
        }
    }

    private function runMigrations(): string
    {
        try {
            Database::init($this->getDatabaseConfig());
            $migrationManager = new MigrationManager();
            $result = $migrationManager->runMigrations();
            
            return $result ? 
                "<div class='alert alert-success'>✅ Migrations executed successfully!</div>" :
                "<div class='alert alert-info'>ℹ️ No new migrations to run.</div>";
        } catch (Exception $e) {
            return "<div class='alert alert-danger'>❌ Migration failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }

    private function seedData(): string
    {
        try {
            Database::init($this->getDatabaseConfig());
            $migrationManager = new MigrationManager();
            $migrationManager->runSeeders();
            
            return "<div class='alert alert-success'>✅ Sample data seeded successfully!</div>";
        } catch (Exception $e) {
            return "<div class='alert alert-danger'>❌ Seeding failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }

    private function createDatabase(): string
    {
        try {
            $config = $this->getDatabaseConfig();
            $dbName = $config['name'];
            
            // Connect without specifying database
            $tempConfig = $config;
            unset($tempConfig['name']);
            
            $dsn = sprintf(
                'mysql:host=%s;port=%d;charset=%s',
                $tempConfig['host'],
                $tempConfig['port'],
                $tempConfig['charset']
            );
            
            $pdo = new \PDO(
                $dsn,
                $tempConfig['username'],
                $tempConfig['password'],
                $tempConfig['options']
            );
            
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            return "<div class='alert alert-success'>✅ Database '{$dbName}' created successfully!</div>";
        } catch (Exception $e) {
            return "<div class='alert alert-danger'>❌ Database creation failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }

    private function getMigrationStatus(): string
    {
        try {
            Database::init($this->getDatabaseConfig());
            $migrationManager = new MigrationManager();
            $status = $migrationManager->getMigrationStatus();
            
            if (empty($status)) {
                return "<div class='alert alert-info'>No migrations found.</div>";
            }
            
            $html = "<div class='table-responsive'><table class='table table-striped'>";
            $html .= "<thead><tr><th>Migration</th><th>Status</th><th>Executed At</th></tr></thead><tbody>";
            
            foreach ($status as $migration) {
                $statusBadge = $migration['executed'] ? 
                    "<span class='badge bg-success'>Executed</span>" : 
                    "<span class='badge bg-warning'>Pending</span>";
                    
                $executedAt = $migration['executed_at'] ?? 'Not executed';
                
                $html .= "<tr>";
                $html .= "<td>" . htmlspecialchars($migration['name']) . "</td>";
                $html .= "<td>{$statusBadge}</td>";
                $html .= "<td>{$executedAt}</td>";
                $html .= "</tr>";
            }
            
            $html .= "</tbody></table></div>";
            return $html;
        } catch (Exception $e) {
            return "<div class='alert alert-warning'>Could not retrieve migration status: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    }

    private function getDatabaseConfig(): array
    {
        return [
            'host' => $_ENV['DB_HOST'] ?? 'localhost',
            'port' => (int)($_ENV['DB_PORT'] ?? 3306),
            'name' => $_ENV['DB_NAME'] ?? 'php_mvc_app',
            'username' => $_ENV['DB_USERNAME'] ?? 'root',
            'password' => $_ENV['DB_PASSWORD'] ?? '',
            'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
            'options' => [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]
        ];
    }
}
