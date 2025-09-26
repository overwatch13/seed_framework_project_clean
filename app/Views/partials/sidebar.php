<!-- Left Sidebar -->
<div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <!-- User Info -->
        <div class="text-center p-3 mb-3 border-bottom">
            <div class="avatar-lg bg-primary rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center text-white">
                <i class="fas fa-user fa-lg"></i>
            </div>
            <h6 class="mb-0"><?= htmlspecialchars($user['name']) ?></h6>
            <small class="text-muted"><?= htmlspecialchars($user['email']) ?></small>
            <div class="mt-2">
                <span class="badge <?= $user['email'] === 'admin@example.com' ? 'bg-danger' : 'bg-secondary' ?>">
                    <?= $user['email'] === 'admin@example.com' ? 'Administrator' : 'User' ?>
                </span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= $_SERVER['REQUEST_URI'] === '/dashboard' ? 'active' : '' ?>" href="/dashboard">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>

            <!-- Profile -->
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/dashboard/profile') === 0 ? 'active' : '' ?>" href="/dashboard/profile">
                    <i class="fas fa-user me-2"></i>
                    My Profile
                </a>
            </li>

            <!-- Users Management -->
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/users') === 0 ? 'active' : '' ?>" href="/users">
                    <i class="fas fa-users me-2"></i>
                    Users
                </a>
            </li>

            <!-- Admin Only Items -->
            <?php if ($user['email'] === 'admin@example.com'): ?>
                <li class="nav-item">
                    <hr class="my-2">
                    <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                        <span>Administration</span>
                    </h6>
                </li>

                <!-- System Settings -->
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/dashboard/settings') === 0 ? 'active' : '' ?>" href="/dashboard/settings">
                        <i class="fas fa-cogs me-2"></i>
                        System Settings
                    </a>
                </li>

                <!-- Database Setup -->
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/setup') === 0 ? 'active' : '' ?>" href="/setup">
                        <i class="fas fa-database me-2"></i>
                        Database Setup
                    </a>
                </li>

                <!-- Analytics -->
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard/analytics">
                        <i class="fas fa-chart-bar me-2"></i>
                        Analytics
                    </a>
                </li>

                <!-- Logs -->
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard/logs">
                        <i class="fas fa-file-alt me-2"></i>
                        System Logs
                    </a>
                </li>
            <?php endif; ?>

            <!-- Tools Section -->
            <li class="nav-item">
                <hr class="my-2">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Tools</span>
                </h6>
            </li>

            <!-- File Manager -->
            <li class="nav-item">
                <a class="nav-link" href="/dashboard/files">
                    <i class="fas fa-folder me-2"></i>
                    File Manager
                </a>
            </li>

            <!-- Cache -->
            <li class="nav-item">
                <a class="nav-link" href="/dashboard/cache">
                    <i class="fas fa-memory me-2"></i>
                    Cache Management
                </a>
            </li>

            <!-- Support -->
            <li class="nav-item">
                <hr class="my-2">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                    <span>Support</span>
                </h6>
            </li>

            <!-- Documentation -->
            <li class="nav-item">
                <a class="nav-link" href="/docs" target="_blank">
                    <i class="fas fa-book me-2"></i>
                    Documentation
                </a>
            </li>

            <!-- Help -->
            <li class="nav-item">
                <a class="nav-link" href="/help">
                    <i class="fas fa-question-circle me-2"></i>
                    Help & Support
                </a>
            </li>
        </ul>

        <!-- Logout Button -->
        <div class="mt-auto p-3 border-top">
            <form method="POST" action="/logout" class="d-grid">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 48px 0 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    min-height: 100vh;
}

.sidebar-heading {
    font-size: .75rem;
    text-transform: uppercase;
}

.sidebar .nav-link {
    font-weight: 500;
    color: #333;
    border-radius: 5px;
    margin: 2px 8px;
    padding: 8px 12px;
}

.sidebar .nav-link:hover {
    color: #007bff;
    background-color: rgba(0, 123, 255, 0.1);
}

.sidebar .nav-link.active {
    color: #007bff;
    background-color: rgba(0, 123, 255, 0.15);
    border-left: 3px solid #007bff;
}

.sidebar .nav-link i {
    width: 16px;
    text-align: center;
}

.avatar-lg {
    width: 60px;
    height: 60px;
}

@media (max-width: 767.98px) {
    .sidebar {
        position: relative;
        top: auto;
        bottom: auto;
        left: auto;
        padding: 0;
        min-height: auto;
    }
}
</style>
