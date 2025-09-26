#!/bin/bash

# PHP MVC Framework Setup Script for Linux/Mac
# This script helps set up the development environment

echo ""
echo "========================================="
echo " PHP MVC Framework - Setup Script"
echo "========================================="
echo ""

# Check if PHP is available
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed or not in PATH"
    echo "Please install PHP first"
    exit 1
fi

echo "[INFO] PHP detected:"
php --version | head -1

# Check if .env file exists
if [ ! -f ".env" ]; then
    echo "[INFO] Creating .env file from template..."
    if [ -f ".env.example" ]; then
        cp ".env.example" ".env"
        echo "[SUCCESS] .env file created"
    else
        echo "[WARNING] .env.example not found, please create .env manually"
    fi
else
    echo "[INFO] .env file already exists"
fi

echo ""
echo "Available Commands:"
echo ""
echo "1. Test database connection"
echo "2. Setup database"
echo "3. Run migrations"
echo "4. Run seeders"
echo "5. Create new migration"
echo "6. Migration status"
echo "7. Open web interface"
echo "8. Exit"
echo ""

while true; do
    read -p "Enter your choice (1-8): " choice
    
    case $choice in
        1)
            echo "[INFO] Testing database connection..."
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
            ;;
        2)
            echo "[INFO] Setting up database..."
            php -r "
            require_once 'config/env.php';
            try {
                \$host = \$_ENV['DB_HOST'];
                \$port = \$_ENV['DB_PORT'];
                \$dbname = \$_ENV['DB_DATABASE'];
                \$username = \$_ENV['DB_USERNAME'];
                \$password = \$_ENV['DB_PASSWORD'];
                \$pdo = new PDO(\"mysql:host=\$host;port=\$port\", \$username, \$password);
                \$pdo->exec(\"CREATE DATABASE IF NOT EXISTS \\\`\$dbname\\\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci\");
                echo \"SUCCESS: Database '\$dbname' created/verified!\n\";
            } catch (Exception \$e) {
                echo 'ERROR: ' . \$e->getMessage() . \"\n\";
            }
            "
            ;;
        3)
            echo "[INFO] Running migrations..."
            php migrate.php run
            ;;
        4)
            echo "[INFO] Running seeders..."
            php migrate.php seed
            ;;
        5)
            read -p "Enter migration name (e.g., create_posts_table): " migname
            if [ ! -z "$migname" ]; then
                echo "[INFO] Creating migration: $migname"
                php migrate.php create "$migname"
            else
                echo "[ERROR] Migration name cannot be empty"
            fi
            ;;
        6)
            echo "[INFO] Migration status:"
            php migrate.php status
            ;;
        7)
            echo "[INFO] Opening web interface..."
            echo "You can access the web interface at: http://localhost/your-project/database-setup.php"
            echo "Make sure your web server is running (Apache/Nginx)"
            if command -v xdg-open &> /dev/null; then
                xdg-open "http://localhost" &
            elif command -v open &> /dev/null; then
                open "http://localhost" &
            fi
            ;;
        8)
            echo "[INFO] Goodbye!"
            exit 0
            ;;
        *)
            echo "[ERROR] Invalid choice. Please select 1-8."
            ;;
    esac
    echo ""
done
