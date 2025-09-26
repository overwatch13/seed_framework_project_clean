<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Dashboard') ?> - <?= htmlspecialchars($_ENV['APP_NAME'] ?? 'PHP MVC Framework') ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <style>
        body {
            font-size: 0.875rem;
        }
        
        .main-content {
            margin-left: 0;
            padding: 20px;
        }
        
        @media (min-width: 768px) {
            .main-content {
                margin-left: 16.66667%; /* Bootstrap col-md-2 width */
            }
        }
        
        @media (min-width: 992px) {
            .main-content {
                margin-left: 16.66667%; /* Bootstrap col-lg-2 width */
            }
        }

        .navbar-toggler {
            padding: 0.25rem 0.5rem;
            font-size: 1.25rem;
            border: 1px solid transparent;
            border-radius: 0.375rem;
        }

        .content-wrapper {
            min-height: calc(100vh - 20px);
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .card-header {
            background-color: rgba(0, 0, 0, 0.03);
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }

        .btn-outline-primary:hover,
        .btn-outline-info:hover,
        .btn-outline-success:hover,
        .btn-outline-warning:hover,
        .btn-outline-secondary:hover {
            color: #fff;
        }

        /* Mobile menu toggle */
        .mobile-toggle {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1050;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 8px 12px;
        }

        @media (min-width: 768px) {
            .mobile-toggle {
                display: none;
            }
        }

        /* Sidebar responsive behavior */
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-toggle d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
    </button>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div id="sidebar" class="collapse d-md-block">
                <?php include __DIR__ . '/../partials/sidebar.php'; ?>
            </div>

            <!-- Main content -->
            <main class="main-content">
                <div class="content-wrapper">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                            <?php if (isset($breadcrumb)): ?>
                                <?php foreach ($breadcrumb as $item): ?>
                                    <?php if (isset($item['url'])): ?>
                                        <li class="breadcrumb-item"><a href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['title']) ?></a></li>
                                    <?php else: ?>
                                        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($item['title']) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php elseif (isset($title) && $title !== 'Dashboard'): ?>
                                <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($title) ?></li>
                            <?php endif; ?>
                        </ol>
                    </nav>

                    <!-- Alerts -->
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= htmlspecialchars($_GET['success']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= htmlspecialchars($_GET['error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['info'])): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle me-2"></i>
                            <?= htmlspecialchars($_GET['info']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Page Content -->
                    <?= $content ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="/assets/js/app.js"></script>
    <!-- Dashboard JS -->
    <script src="/assets/js/dashboard.js"></script>
</body>
</html>
