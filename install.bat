@echo off
REM PHP MVC Framework Setup Script for Windows
REM This script helps set up the development environment

echo.
echo =========================================
echo  PHP MVC Framework - Setup Script
echo =========================================
echo.

REM Check if PHP is available
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not installed or not in PATH
    echo Please install PHP and add it to your system PATH
    pause
    exit /b 1
)

echo [INFO] PHP detected: 
php --version | findstr /C:"PHP"

REM Check if .env file exists
if not exist ".env" (
    echo [INFO] Creating .env file from template...
    if exist ".env.example" (
        copy ".env.example" ".env" >nul
        echo [SUCCESS] .env file created
    ) else (
        echo [WARNING] .env.example not found, please create .env manually
    )
) else (
    echo [INFO] .env file already exists
)

echo.
echo Available Commands:
echo.
echo 1. Test database connection
echo 2. Setup database
echo 3. Run migrations
echo 4. Run seeders
echo 5. Create new migration
echo 6. Migration status
echo 7. Open web interface
echo 8. Exit
echo.

:menu
set /p choice="Enter your choice (1-8): "

if "%choice%"=="1" (
    echo [INFO] Testing database connection...
    php -r "
    require_once 'config/env.php';
    require_once 'core/Database.php';
    use App\Core\Database;
    try {
        Database::init([
            'host' => \$_ENV['DB_HOST'],
            'port' => (int)\$_ENV['DB_PORT'],
            'database' => \$_ENV['DB_DATABASE'],
            'username' => \$_ENV['DB_USERNAME'],
            'password' => \$_ENV['DB_PASSWORD'],
            'charset' => 'utf8mb4',
            'options' => [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        ]);
        \$db = Database::getConnection();
        echo 'SUCCESS: Database connection established!\n';
        \$result = \$db->query('SELECT VERSION()')->fetch();
        echo 'MySQL Version: ' . \$result['VERSION()'] . '\n';
    } catch (Exception \$e) {
        echo 'ERROR: ' . \$e->getMessage() . '\n';
    }
    "
    goto menu
)

if "%choice%"=="2" (
    echo [INFO] Setting up database...
    php -r "
    require_once 'config/env.php';
    try {
        \$host = \$_ENV['DB_HOST'];
        \$port = \$_ENV['DB_PORT'];
        \$dbname = \$_ENV['DB_DATABASE'];
        \$username = \$_ENV['DB_USERNAME'];
        \$password = \$_ENV['DB_PASSWORD'];
        \$pdo = new PDO(\"mysql:host=\$host;port=\$port\", \$username, \$password);
        \$pdo->exec(\"CREATE DATABASE IF NOT EXISTS \`\$dbname\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci\");
        echo \"SUCCESS: Database '\$dbname' created/verified!\n\";
    } catch (Exception \$e) {
        echo 'ERROR: ' . \$e->getMessage() . \"\n\";
    }
    "
    goto menu
)

if "%choice%"=="3" (
    echo [INFO] Running migrations...
    php migrate.php run
    goto menu
)

if "%choice%"=="4" (
    echo [INFO] Running seeders...
    php migrate.php seed
    goto menu
)

if "%choice%"=="5" (
    set /p migname="Enter migration name (e.g., create_posts_table): "
    if not "%migname%"=="" (
        echo [INFO] Creating migration: %migname%
        php migrate.php create %migname%
    ) else (
        echo [ERROR] Migration name cannot be empty
    )
    goto menu
)

if "%choice%"=="6" (
    echo [INFO] Migration status:
    php migrate.php status
    goto menu
)

if "%choice%"=="7" (
    echo [INFO] Opening web interface...
    echo You can access the web interface at: http://localhost/your-project/database-setup.php
    echo Make sure your web server is running (Apache/Nginx)
    start http://localhost
    goto menu
)

if "%choice%"=="8" (
    echo [INFO] Goodbye!
    exit /b 0
)

echo [ERROR] Invalid choice. Please select 1-8.
goto menu
