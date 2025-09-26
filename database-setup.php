<?php
/**
 * PHP MVC Framework - Database Setup & Migration Manager
 * 
 * This script provides a web interface for:
 * - Testing database connections
 * - Running migrations
 * - Managing database schema
 * - Seeding sample data
 */

// Load environment configuration
require_once __DIR__ . '/config/env.php';

// Load core classes
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/database/MigrationManager.php';

use App\Core\Database;
use App\Database\MigrationManager;

$message = '';
$migrationStatus = '';
$connectionTest = '';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Test database connection
    if (($_POST['action'] ?? '') === 'test_connection') {
        try {
            $db = Database::getInstance();
            $result = $db->fetchOne("SELECT 'Connection successful!' as status, VERSION() as mysql_version, DATABASE() as current_db");
            
            $connectionTest = "
                <div class='alert alert-success'>
                    <h4>✅ Database Connection Successful</h4>
                    <p><strong>Status:</strong> {$result['status']}</p>
                    <p><strong>MySQL Version:</strong> {$result['mysql_version']}</p>
                    <p><strong>Current Database:</strong> " . ($result['current_db'] ?: 'None selected') . "</p>
                </div>
            ";
        } catch (Exception $e) {
            $connectionTest = "
                <div class='alert alert-danger'>
                    <h4>❌ Connection Failed</h4>
                    <p>Error: " . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Get migration status
    elseif (($_POST['action'] ?? '') === 'migration_status') {
        try {
            $manager = new MigrationManager();
            $migrations = $manager->getMigrationStatus();
            
            $migrationStatus = '<div class="card"><div class="card-body">';
            $migrationStatus .= '<h4>📊 Migration Status</h4>';
            
            if (empty($migrations)) {
                $migrationStatus .= '<p class="text-muted">No migrations found.</p>';
            } else {
                $migrationStatus .= '
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Migration</th>
                                    <th>Status</th>
                                    <th>Batch</th>
                                    <th>Executed At</th>
                                </tr>
                            </thead>
                            <tbody>
                ';
                
                foreach ($migrations as $migration) {
                    $status = $migration['executed'] ? 
                        '<span class="badge bg-success">✅ Executed</span>' : 
                        '<span class="badge bg-warning">⏳ Pending</span>';
                    $batch = $migration['executed'] ? $migration['batch'] : '-';
                    $executedAt = $migration['executed_at'] ?? '-';
                    
                    $migrationStatus .= "
                        <tr>
                            <td><code>{$migration['name']}</code></td>
                            <td>$status</td>
                            <td>$batch</td>
                            <td>$executedAt</td>
                        </tr>
                    ";
                }
                
                $migrationStatus .= '</tbody></table></div>';
                $migrationStatus .= '<p class="mt-3"><strong>Total:</strong> ' . count($migrations) . ' migrations</p>';
            }
            
            $migrationStatus .= '</div></div>';
            
        } catch (Exception $e) {
            $migrationStatus = "
                <div class='alert alert-danger'>
                    <h4>❌ Error Loading Migration Status</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Run migrations
    elseif (($_POST['action'] ?? '') === 'run_migrations') {
        try {
            $manager = new MigrationManager();
            
            ob_start();
            $result = $manager->runMigrations();
            $output = ob_get_clean();
            
            if ($result) {
                $message = "
                    <div class='alert alert-success'>
                        <h4>✅ Migrations Executed Successfully</h4>
                        <pre class='mt-3 p-3 bg-light border rounded'>" . htmlspecialchars($output) . "</pre>
                    </div>
                ";
            } else {
                $message = "
                    <div class='alert alert-info'>
                        <h4>ℹ️ No Pending Migrations</h4>
                        <p>All migrations are up to date.</p>
                    </div>
                ";
            }
            
        } catch (Exception $e) {
            $message = "
                <div class='alert alert-danger'>
                    <h4>❌ Migration Error</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Rollback migrations
    elseif (($_POST['action'] ?? '') === 'rollback_migrations') {
        try {
            $manager = new MigrationManager();
            
            ob_start();
            $result = $manager->rollbackLastBatch();
            $output = ob_get_clean();
            
            if ($result) {
                $message = "
                    <div class='alert alert-success'>
                        <h4>✅ Rollback Completed Successfully</h4>
                        <pre class='mt-3 p-3 bg-light border rounded'>" . htmlspecialchars($output) . "</pre>
                    </div>
                ";
            } else {
                $message = "
                    <div class='alert alert-info'>
                        <h4>ℹ️ Nothing to Rollback</h4>
                        <p>No migrations to rollback.</p>
                    </div>
                ";
            }
            
        } catch (Exception $e) {
            $message = "
                <div class='alert alert-danger'>
                    <h4>❌ Rollback Error</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Run seeders
    elseif (($_POST['action'] ?? '') === 'run_seeders') {
        try {
            $manager = new MigrationManager();
            
            ob_start();
            $manager->runSeeders();
            $output = ob_get_clean();
            
            $message = "
                <div class='alert alert-success'>
                    <h4>✅ Seeders Executed Successfully</h4>
                    <pre class='mt-3 p-3 bg-light border rounded'>" . htmlspecialchars($output) . "</pre>
                </div>
            ";
            
        } catch (Exception $e) {
            $message = "
                <div class='alert alert-danger'>
                    <h4>❌ Seeder Error</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Create migration
    elseif (($_POST['action'] ?? '') === 'create_migration' && !empty(trim($_POST['migration_name'] ?? ''))) {
        try {
            $migrationName = trim($_POST['migration_name'] ?? '');
            $manager = new MigrationManager();
            $filename = $manager->createMigration($migrationName);
            
            $message = "
                <div class='alert alert-success'>
                    <h4>✅ Migration Created Successfully</h4>
                    <p>Migration file created: <code>$filename</code></p>
                    <p class='mb-0'>You can now edit the migration file to add your schema changes.</p>
                </div>
            ";
            
        } catch (Exception $e) {
            $message = "
                <div class='alert alert-danger'>
                    <h4>❌ Migration Creation Error</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
    
    // Initial database setup
    elseif (($_POST['action'] ?? '') === 'setup_database') {
        try {
            $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
            $port = $_ENV['DB_PORT'] ?? 3306;
            $dbname = $_ENV['DB_DATABASE'] ?? 'php_mvc_app';
            $username = $_ENV['DB_USERNAME'] ?? 'root';
            $password = $_ENV['DB_PASSWORD'] ?? '';
            
            // Connect without database to create it
            $pdo = new PDO("mysql:host=$host;port=$port", $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            
            // Create database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$dbname`");
            
            $message = "
                <div class='alert alert-success'>
                    <h4>✅ Database Setup Complete</h4>
                    <p>Database '<strong>$dbname</strong>' has been created/verified.</p>
                    <p>You can now run migrations to set up your tables.</p>
                </div>
            ";
            
        } catch (Exception $e) {
            $message = "
                <div class='alert alert-danger'>
                    <h4>❌ Database Setup Error</h4>
                    <p>" . htmlspecialchars($e->getMessage()) . "</p>
                </div>
            ";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - PHP MVC Framework</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .btn-group-custom .btn { margin-right: 0.5rem; margin-bottom: 0.5rem; }
        pre { 
            max-height: 400px; 
            overflow-y: auto; 
            font-size: 0.875rem;
        }
        .navbar-brand { font-weight: 600; }
        .alert { border: none; }
        code { 
            color: #e83e8c; 
            background-color: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">
                <i class="bi bi-database"></i> PHP MVC Framework - Database Setup
            </span>
        </div>
    </nav>

    <div class="container my-4">
        <!-- Status Messages -->
        <?php if ($message): ?>
            <?= $message ?>
        <?php endif; ?>
        
        <?php if ($connectionTest): ?>
            <?= $connectionTest ?>
        <?php endif; ?>

        <!-- Connection Test Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-plug"></i> Database Connection</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Test your database connection to ensure everything is configured correctly.</p>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="test_connection">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Test Connection
                            </button>
                        </form>
                        
                        <form method="POST" class="d-inline ms-2">
                            <input type="hidden" name="action" value="setup_database">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-database-add"></i> Setup Database
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Migration Management Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-arrow-up-circle"></i> Migration Management</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Manage database schema changes using migrations.</p>
                        
                        <div class="btn-group-custom">
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="migration_status">
                                <button type="submit" class="btn btn-info">
                                    <i class="bi bi-list-check"></i> Check Status
                                </button>
                            </form>
                            
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="run_migrations">
                                <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to run all pending migrations?')">
                                    <i class="bi bi-play-circle"></i> Run Migrations
                                </button>
                            </form>
                            
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="rollback_migrations">
                                <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to rollback the last batch of migrations?')">
                                    <i class="bi bi-arrow-counterclockwise"></i> Rollback Last Batch
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Migration Status Display -->
        <?php if ($migrationStatus): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <?= $migrationStatus ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Create New Migration Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-file-plus"></i> Create New Migration</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="create_migration">
                            <div class="mb-3">
                                <label for="migration_name" class="form-label">Migration Name:</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="migration_name" 
                                       name="migration_name" 
                                       placeholder="e.g., create_users_table"
                                       pattern="[a-zA-Z0-9_]+"
                                       title="Only letters, numbers, and underscores allowed">
                                <div class="form-text">Use snake_case naming convention (e.g., create_users_table, add_email_to_users)</div>
                            </div>
                            <button type="submit" class="btn btn-info">
                                <i class="bi bi-file-plus"></i> Create Migration
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Seeders Card -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-database"></i> Database Seeders</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Populate your database with sample data for development and testing.</p>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action" value="run_seeders">
                            <button type="submit" class="btn btn-warning" onclick="return confirm('This will add sample data to your database. Continue?')">
                                <i class="bi bi-database-fill-add"></i> Run Seeders
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Environment Info Card -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear"></i> Current Configuration</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Database Settings:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Host:</strong> <?= htmlspecialchars($_ENV['DB_HOST'] ?? 'Not set') ?></li>
                                    <li><strong>Port:</strong> <?= htmlspecialchars($_ENV['DB_PORT'] ?? 'Not set') ?></li>
                                    <li><strong>Database:</strong> <?= htmlspecialchars($_ENV['DB_DATABASE'] ?? 'Not set') ?></li>
                                    <li><strong>Username:</strong> <?= htmlspecialchars($_ENV['DB_USERNAME'] ?? 'Not set') ?></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Environment:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>App Environment:</strong> <?= htmlspecialchars($_ENV['APP_ENV'] ?? 'Not set') ?></li>
                                    <li><strong>Debug Mode:</strong> <?= ($_ENV['APP_DEBUG'] ?? 'false') === 'true' ? 'Enabled' : 'Disabled' ?></li>
                                    <li><strong>PHP Version:</strong> <?= PHP_VERSION ?></li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                Configure these settings in your <code>.env</code> file. 
                                <a href="SETUP.md" target="_blank">View setup instructions</a>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-light py-3 mt-5">
        <div class="container text-center text-muted">
            <small>PHP MVC Framework Database Setup Tool</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
