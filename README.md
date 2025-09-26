# PHP MVC Framework Scaffold

A lightweight, modern PHP MVC framework scaffold built with PHP 8.3+ and Bootstrap 5. This scaffold provides a solid foundation for building web applications with clean architecture and modern PHP practices.

## Database Setup

This framework includes a comprehensive database migration and seeding system.

### Quick Setup

1. **Web Interface**: Open `database-setup.php` in your browser for a GUI interface
2. **Command Line**: Use the setup scripts:
   - Windows: `install.bat`
   - Linux/Mac: `./install.sh`

### Manual Setup

1. **Create your database**:
   ```sql
   CREATE DATABASE your_app_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Update your `.env` file** with database credentials

3. **Run migrations**:
   ```bash
   php migrate.php run
   ```

4. **Seed sample data** (optional):
   ```bash
   php migrate.php seed
   ```

### Migration Commands

- `php migrate.php status` - Show migration status
- `php migrate.php run` - Run pending migrations
- `php migrate.php rollback` - Rollback last batch
- `php migrate.php create migration_name` - Create new migration
- `php migrate.php seed` - Run seeders

### Creating Migrations

```bash
php migrate.php create create_posts_table
```

This creates a new migration file in `database/migrations/` with up() and down() methods.

### Sample Migration

```php
public function up(): void
{
    $sql = "
        CREATE TABLE posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT,
            user_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    $this->db->execute($sql);
}
```

## Framework Features

### 🏗️ **Core Architecture**
- Modern PHP 8.1+ with strict typing and PSR-4 autoloading
- Clean MVC (Model-View-Controller) pattern
- Flexible routing system with parameter extraction
- Database abstraction layer with query builder
- Environment-based configuration management

### 🗄️ **Database & Migrations**
- Complete migration system with batch rollbacks
- Database seeding for sample data
- Schema versioning and management
- Web-based database setup interface
- Command-line migration tools

### 🔐 **Security Features**
- CSRF (Cross-Site Request Forgery) protection
- XSS (Cross-Site Scripting) prevention
- SQL injection protection via prepared statements
- Secure password hashing
- Session management with security headers

### 🚀 **Advanced Features**
- **Middleware System**: CORS, Authentication, Rate Limiting
- **Validation System**: Comprehensive form validation with custom rules
- **Caching System**: File-based caching with TTL support
- **Event System**: Decoupled event dispatching and listening
- **CLI Commands**: Artisan-like command system for development tasks

### 🎨 **Frontend & Assets**
- Bootstrap 5 integration with responsive design
- CSS custom properties for easy theming
- JavaScript utilities and AJAX helpers
- File upload management with security validation
- Asset organization and management

### 🛠️ **Development Tools**
- **Console Commands**: `php console` for development tasks
- **Docker Support**: Complete containerization setup
- **Testing Framework**: PHPUnit integration with sample tests
- **Composer Support**: Modern dependency management
- **Cross-platform Setup**: Scripts for Windows, Linux, and Mac

## 📋 Requirements

- **PHP 8.3+** with extensions: PDO, MySQL, mbstring, openssl
- **MySQL 5.7+** or **MariaDB 10.3+**
- **Web Server** - Apache with mod_rewrite or Nginx
- **Composer** (optional, for additional packages)

## 🏗 Project Structure

```
your-project/
├── app/
│   ├── Controllers/        # Application controllers
│   │   └── HomeController.php
│   ├── Models/            # Data models
│   │   ├── BaseModel.php
│   │   └── User.php
│   ├── Views/             # View templates
│   │   ├── layouts/       # Layout templates
│   │   └── home/          # Home page views
│   └── Services/          # Business logic services
├── core/                  # Framework core files
│   ├── Database.php       # Database abstraction
│   ├── Router.php         # URL routing
│   ├── BaseController.php # Controller base class
│   ├── EnvLoader.php      # Environment loader
│   └── Autoloader.php     # Class autoloader
├── config/
│   ├── app.php           # Application configuration
│   ├── database.php      # Database configuration
│   └── constants.php     # Application constants
├── database/
│   ├── migrations/       # Database migrations
│   └── seeders/         # Database seeders
├── public/              # Web accessible files
│   ├── assets/         # CSS, JS, images
│   │   ├── css/
│   │   └── js/
│   ├── uploads/        # User uploads
│   └── index.php       # Application entry point
├── logs/               # Application logs
├── .env.example        # Environment variables template
├── .htaccess          # Apache configuration
├── .gitignore         # Git ignore rules
└── README.md
```

## 🚀 Quick Start

### 1. Project Setup

**Step 1: Copy the scaffold**
```bash
# Copy this scaffold to your project directory
cp -r php-mvc-scaffold your-project-name
cd your-project-name
```

**Step 2: Update namespaces**
Find and replace `App\` with your project namespace in all PHP files:
- `core/*.php`
- `app/**/*.php`
- `config/*.php`

### 2. Environment Configuration

```bash
# Copy environment template
cp .env.example .env
```

**Edit .env with your settings:**
```env
# Application
APP_NAME="Your Application"
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost/your-project

# Database
DB_HOST=localhost
DB_PORT=3306
DB_NAME=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Security
ENCRYPTION_KEY=your-32-character-secret-key
JWT_SECRET=your-jwt-secret-key
```

### 3. Database Setup

**Create your database:**
```sql
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Initialize database:**
```bash
# Run setup script
php setup-db.php

# Or use web interface
http://localhost/your-project/simple-setup.php
```

## 📚 Usage Guide

### Creating Controllers

```php
<?php
namespace YourProject\Controllers;

use YourProject\Core\BaseController;
use YourProject\Models\User;

class UserController extends BaseController
{
    private User $userModel;
    
    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }
    
    public function index()
    {
        $users = $this->userModel->all();
        $this->render('users/index', ['users' => $users]);
    }
    
    public function create()
    {
        if ($this->getPost()) {
            $data = $this->getPost();
            $userId = $this->userModel->create($data);
            
            if ($userId) {
                $this->redirect('/users');
            }
        }
        
        $this->render('users/create');
    }
}
```

### Creating Models

```php
<?php
namespace YourProject\Models;

class Post extends BaseModel
{
    protected string $table = 'posts';
    protected array $fillable = ['title', 'content', 'user_id'];
    protected array $casts = [
        'id' => 'int',
        'user_id' => 'int',
        'published_at' => 'date'
    ];
    
    public function getPublishedPosts(): array
    {
        return $this->where('status', 'published');
    }
    
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)[0] ?? null;
    }
}
```

### Creating Views

```php
<!-- app/Views/users/index.php -->
<div class="container py-4">
    <h1>Users</h1>
    
    <div class="row">
        <?php foreach ($users as $user): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($user['name']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($user['email']) ?></p>
                    <a href="/users/<?= $user['id'] ?>" class="btn btn-primary">View</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
```

### Database Operations

```php
// Using Database class directly
use YourProject\Core\Database;

$users = Database::fetchAll("SELECT * FROM users WHERE status = ?", ['active']);
$user = Database::fetchOne("SELECT * FROM users WHERE id = ?", [1]);
Database::execute("UPDATE users SET last_login = NOW() WHERE id = ?", [1]);

// Using models (recommended)
$userModel = new User();
$users = $userModel->all();
$user = $userModel->find(1);
$userModel->update(1, ['name' => 'New Name']);
```

### Routing

```php
// In your main index.php or routes file
use YourProject\Core\Router;

Router::get('/', 'HomeController@index');
Router::get('/users', 'UserController@index');
Router::post('/users', 'UserController@create');
Router::get('/users/{id}', 'UserController@show');
Router::get('/api/users', 'ApiController@users');

Router::dispatch();
```

## 🗄 Database Migrations

```php
// Create migration
php migrate.php --create=create_posts_table

// Migration file example
return [
    'up' => "
        CREATE TABLE posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            user_id INT NOT NULL,
            status ENUM('draft', 'published') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status)
        );
    ",
    'down' => "DROP TABLE IF EXISTS posts;"
];

// Run migrations
php migrate.php

// Rollback last batch
php migrate.php --rollback
```

## 🔐 Security Features

- **CSRF Protection** - Built-in token generation and validation
- **SQL Injection Prevention** - All queries use prepared statements
- **XSS Protection** - HTML escaping in views with `htmlspecialchars()`
- **Password Security** - bcrypt hashing with `password_hash()`
- **Session Security** - Secure session configuration
- **Input Validation** - Request data filtering and validation

## 🎨 Frontend Development

**CSS and JavaScript files:**
- Place CSS files in `public/assets/css/`
- Place JS files in `public/assets/js/`
- Images go in `public/assets/images/`

**Bootstrap 5 is included by default:**
```html
<!-- Already included in main layout -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
```

## 🚀 Production Deployment

**Pre-deployment checklist:**
- [ ] Set `APP_ENV=production` in .env
- [ ] Set `APP_DEBUG=false` in .env
- [ ] Update `APP_URL` to your domain
- [ ] Configure proper database credentials
- [ ] Set secure `ENCRYPTION_KEY` and `JWT_SECRET`
- [ ] Configure file permissions (755 for directories, 644 for files)
- [ ] Set up SSL certificate
- [ ] Configure web server properly

**Apache Virtual Host Example:**
```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/your-project/public
    
    <Directory /path/to/your-project/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## 🔧 Advanced Features

### Custom Services
```php
<?php
namespace YourProject\Services;

class EmailService
{
    public function sendWelcomeEmail(string $email, string $name): bool
    {
        // Email sending logic
        return true;
    }
}
```

### API Development
```php
<?php
namespace YourProject\Controllers;

class ApiController extends BaseController
{
    public function users()
    {
        $users = (new User())->all();
        $this->json(['success' => true, 'data' => $users]);
    }
}
```

### Custom Middleware (extend as needed)
```php
// Add authentication middleware
protected function requireAuth(): void
{
    if (!isset($_SESSION['user_id'])) {
        $this->redirect('/login');
    }
}
```

## 🖥️ Console Commands

The framework includes a powerful console system similar to Laravel's Artisan:

```bash
# Show available commands
php console

# Clear application cache  
php console cache:clear

# Create new controller with CRUD methods
php console make:controller UserController

# Migration management
php console migrate:status
php console migrate:run
php console migrate:rollback
php console migrate:create create_posts_table

# Database seeding
php console db:seed
```

### Custom Commands

Create your own commands by extending the base Command class:

```php
<?php
namespace App\Commands;

class CustomCommand extends Command
{
    protected string $name = 'custom:command';
    protected string $description = 'Description of your command';

    public function handle(array $args = []): int
    {
        $this->info('Executing custom command...');
        // Your command logic here
        $this->success('Command completed!');
        return 0;
    }
}
```

## 🧪 Advanced Features Usage

### Validation System
```php
use App\Core\Validation\Validator;

$validator = Validator::make($_POST, [
    'name' => 'required|min:3|max:50',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|min:8|confirmed'
]);

if ($validator->validate()) {
    // Process valid data
} else {
    $errors = $validator->getErrors();
    // Handle validation errors
}
```

### Caching System
```php
use App\Core\Cache\FileCache;

$cache = FileCache::getInstance();

// Store data
$cache->put('user:123', $userData, 3600); // 1 hour TTL

// Retrieve data
$user = $cache->get('user:123', $defaultValue);

// Remember pattern
$users = $cache->remember('all_users', function() {
    return (new User())->all();
}, 1800); // 30 minutes
```

### Event System
```php
use App\Core\Events\EventDispatcher;

// Listen for events
EventDispatcher::listen('user.created', function($payload) {
    // Send welcome email
    mail($payload['email'], 'Welcome!', 'Welcome to our app!');
});

// Dispatch events
EventDispatcher::dispatch('user.created', [
    'id' => $user['id'],
    'email' => $user['email']
]);
```

### Middleware Usage
```php
use App\Middleware\AuthMiddleware;
use App\Middleware\RateLimitMiddleware;

// Apply middleware in your routes or controllers
$authMiddleware = new AuthMiddleware();
$rateLimitMiddleware = new RateLimitMiddleware(100, 3600); // 100 requests per hour

$authMiddleware->handle(function() use ($rateLimitMiddleware) {
    $rateLimitMiddleware->handle(function() {
        // Your protected route logic
    });
});
```

## 🛠 Development Tools

**Debugging:**
- Set `APP_DEBUG=true` for detailed error messages
- Check `logs/app.log` for application logs
- Use `var_dump()` and `error_log()` for debugging

**Database Tools:**
- Use phpMyAdmin or similar for database management
- Run `php migrate.php --status` to check migration status
- Use `Database::execute()` for custom queries

## 🤝 Contributing

1. Follow PSR-12 coding standards
2. Write meaningful commit messages
3. Add comments for complex logic
4. Test your changes thoroughly
5. Update documentation as needed

## 📄 License

This framework scaffold is provided as-is for educational and development purposes. Feel free to modify and use in your projects.

---

**🚀 Happy Coding!**

Built with ❤️ using PHP 8.3+ and modern web development practices.
