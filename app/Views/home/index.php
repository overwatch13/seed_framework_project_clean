<div class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="fas fa-rocket me-3"></i>
                    <?= htmlspecialchars($title) ?>
                </h1>
                <p class="lead mb-4"><?= htmlspecialchars($message) ?></p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="/about" class="btn btn-light btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Learn More
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-star me-2"></i>Features
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<section id="features" class="py-5">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="display-5 fw-bold mb-3">Framework Features</h2>
                <p class="lead text-muted">Everything you need to build modern web applications</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($features as $index => $feature): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="card-title"><?= htmlspecialchars($feature) ?></h5>
                        <p class="card-text text-muted">Ready to use out of the box</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h3 class="card-title mb-4">
                            <i class="fas fa-rocket text-primary me-2"></i>
                            Quick Start Guide
                        </h3>
                        
                        <ol class="list-group list-group-numbered">
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">Configure Environment</div>
                                    Copy .env.example to .env and update your settings
                                </div>
                                <span class="badge bg-primary rounded-pill">1</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">Setup Database</div>
                                    Create your database and run migrations
                                </div>
                                <span class="badge bg-primary rounded-pill">2</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">Start Building</div>
                                    Create controllers, models, and views for your app
                                </div>
                                <span class="badge bg-primary rounded-pill">3</span>
                            </li>
                        </ol>
                        
                        <div class="mt-4">
                            <a href="setup" class="btn btn-primary me-3">
                                <i class="fas fa-cog me-2"></i>Run Setup
                            </a>
                            <a href="https://github.com" class="btn btn-outline-secondary">
                                <i class="fab fa-github me-2"></i>Documentation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
