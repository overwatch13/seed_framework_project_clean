<!-- Dashboard Page -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-calendar"></i>
                This week
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Today</a></li>
                <li><a class="dropdown-item" href="#">Yesterday</a></li>
                <li><a class="dropdown-item" href="#">Last 7 days</a></li>
                <li><a class="dropdown-item" href="#">Last 30 days</a></li>
            </ul>
        </div>
        <a href="/dashboard/profile" class="btn btn-sm btn-primary">
            <i class="fas fa-user"></i>
            Profile
        </a>
    </div>
</div>

<!-- Welcome Message -->
<div class="alert alert-primary" role="alert">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Welcome back, <?= htmlspecialchars($user['name']) ?>!</strong>
    <?php if ($user['email'] === 'admin@example.com'): ?>
        You have administrator privileges.
    <?php else: ?>
        Thanks for using our platform.
    <?php endif; ?>
</div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Total Users</h5>
                            <h2 class="mb-0"><?= htmlspecialchars($stats['total_users']) ?></h2>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Active Users</h5>
                            <h2 class="mb-0"><?= htmlspecialchars($stats['active_users']) ?></h2>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Your Role</h5>
                            <h6 class="mb-0">
                                <?= $user['email'] === 'admin@example.com' ? 'Administrator' : 'User' ?>
                            </h6>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="row">
        <!-- Recent Users -->
        <div class="col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Users
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($stats['recent_users'])): ?>
                        <p class="text-muted text-center py-3">No users found</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Email</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['recent_users'] as $recentUser): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-light rounded-circle me-2 d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-user text-muted"></i>
                                                    </div>
                                                    <strong><?= htmlspecialchars($recentUser['name']) ?></strong>
                                                </div>
                                            </td>
                                            <td><?= htmlspecialchars($recentUser['email']) ?></td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= is_object($recentUser['created_at']) ? $recentUser['created_at']->format('M j, Y') : date('M j, Y', strtotime($recentUser['created_at'])) ?>
                                                </small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-grid gap-2 flex-grow-1">
                        <a href="/dashboard/profile" class="btn btn-outline-primary">
                            <i class="fas fa-user-edit me-2"></i>Edit Profile
                        </a>
                        <a href="/users" class="btn btn-outline-info">
                            <i class="fas fa-users me-2"></i>Manage Users
                        </a>
                        <?php if ($user['email'] === 'admin@example.com'): ?>
                            <a href="/dashboard/settings" class="btn btn-outline-warning">
                                <i class="fas fa-cogs me-2"></i>System Settings
                            </a>
                            <a href="/setup" class="btn btn-outline-secondary">
                                <i class="fas fa-database me-2"></i>Database Setup
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>System Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <strong>PHP Version:</strong><br>
                            <span class="text-muted"><?= PHP_VERSION ?></span>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>Framework:</strong><br>
                            <span class="text-muted">Custom PHP MVC</span>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>Database:</strong><br>
                            <span class="text-muted">MySQL</span>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>Environment:</strong><br>
                            <span class="text-muted"><?= $_ENV['APP_ENV'] ?? 'production' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
}
</style>
