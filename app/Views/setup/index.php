<!-- Database Setup Page -->
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-4 text-primary">
                    <i class="fas fa-database me-3"></i>Database Setup
                </h1>
                <p class="lead text-muted">Configure and initialize your database</p>
            </div>

            <?php if (!empty($message)): ?>
                <?= $message ?>
            <?php endif; ?>

            <!-- Database Configuration Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle me-2"></i>Current Configuration</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr><td><strong>Host:</strong></td><td><?= htmlspecialchars($_ENV['DB_HOST'] ?? 'localhost') ?></td></tr>
                                <tr><td><strong>Port:</strong></td><td><?= htmlspecialchars($_ENV['DB_PORT'] ?? '3306') ?></td></tr>
                                <tr><td><strong>Database:</strong></td><td><?= htmlspecialchars($_ENV['DB_NAME'] ?? 'php_mvc_app') ?></td></tr>
                                <tr><td><strong>Username:</strong></td><td><?= htmlspecialchars($_ENV['DB_USERNAME'] ?? 'root') ?></td></tr>
                                <tr><td><strong>Password:</strong></td><td><?= !empty($_ENV['DB_PASSWORD']) ? '••••••••' : '<em>Empty</em>' ?></td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-tools me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="setup" class="d-grid gap-2">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                <button type="submit" name="action" value="test_connection" class="btn btn-outline-primary">
                                    <i class="fas fa-plug me-2"></i>Test Connection
                                </button>
                                <button type="submit" name="action" value="create_database" class="btn btn-outline-success">
                                    <i class="fas fa-plus me-2"></i>Create Database
                                </button>
                                <button type="submit" name="action" value="run_migrations" class="btn btn-primary">
                                    <i class="fas fa-play me-2"></i>Run Migrations
                                </button>
                                <button type="submit" name="action" value="seed_data" class="btn btn-outline-warning">
                                    <i class="fas fa-seedling me-2"></i>Seed Sample Data
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Connection Test Results -->
            <?php if (!empty($connectionTest)): ?>
                <div class="mb-4">
                    <?= $connectionTest ?>
                </div>
            <?php endif; ?>

            <!-- Migration Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5><i class="fas fa-list me-2"></i>Migration Status</h5>
                </div>
                <div class="card-body">
                    <?= $migrationStatus ?>
                </div>
            </div>

            <!-- Setup Steps -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-clipboard-list me-2"></i>Setup Steps</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>1. Test Database Connection</h6>
                            <p class="text-muted small">Verify that your database credentials are correct and the server is reachable.</p>
                            
                            <h6>2. Create Database</h6>
                            <p class="text-muted small">Create the database if it doesn't exist (requires MySQL CREATE privileges).</p>
                            
                            <h6>3. Run Migrations</h6>
                            <p class="text-muted small">Create all necessary tables and schema structures.</p>
                        </div>
                        <div class="col-md-6">
                            <h6>4. Seed Sample Data</h6>
                            <p class="text-muted small">Populate tables with initial/sample data for development.</p>
                            
                            <h6>5. Test Application</h6>
                            <p class="text-muted small">Navigate back to the main application and test functionality.</p>
                            
                            <div class="mt-3">
                                <a href="/" class="btn btn-success">
                                    <i class="fas fa-home me-2"></i>Back to Application
                                </a>
                                <a href="/login" class="btn btn-outline-primary ms-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Test Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-question-circle me-2"></i>Troubleshooting</h5>
                </div>
                <div class="card-body">
                    <div class="accordion" id="troubleshootAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#connection-issues">
                                    Connection Issues
                                </button>
                            </h2>
                            <div id="connection-issues" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                <div class="accordion-body">
                                    <ul>
                                        <li>Ensure MySQL/MariaDB is running in WAMP</li>
                                        <li>Check your .env file database credentials</li>
                                        <li>Verify the database server is accessible on the specified port</li>
                                        <li>Make sure the database user has appropriate permissions</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#migration-issues">
                                    Migration Issues
                                </button>
                            </h2>
                            <div id="migration-issues" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                <div class="accordion-body">
                                    <ul>
                                        <li>Ensure the database exists before running migrations</li>
                                        <li>Check that the database user has CREATE/ALTER privileges</li>
                                        <li>Review migration files in the database/migrations folder</li>
                                        <li>Check Apache/PHP error logs for detailed error messages</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
