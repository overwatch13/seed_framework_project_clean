<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold"><?= htmlspecialchars($title) ?></h1>
                <p class="lead text-muted"><?= htmlspecialchars($description) ?></p>
            </div>
            
            <div class="card shadow">
                <div class="card-body p-5">
                    <h3 class="mb-4">About This Framework</h3>
                    
                    <p>This PHP MVC framework scaffold was created to provide a solid foundation for building modern web applications. It follows best practices and includes essential features that most web applications need.</p>
                    
                    <h4 class="mt-4 mb-3">Key Benefits</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Clean MVC architecture</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Database abstraction with PDO</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Built-in migration system</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Environment-based configuration</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Security features included</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Bootstrap 5 integration</li>
                    </ul>
                    
                    <h4 class="mt-4 mb-3">Technology Stack</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Backend:</h6>
                            <ul>
                                <li>PHP 8.3+</li>
                                <li>PDO for database</li>
                                <li>Custom MVC framework</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Frontend:</h6>
                            <ul>
                                <li>Bootstrap 5</li>
                                <li>Font Awesome icons</li>
                                <li>Responsive design</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="/" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
