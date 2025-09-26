<?php
declare(strict_types=1);

use App\Core\Database;

/**
 * Create user profiles table
 */
class CreateUserProfilesTable
{
    public function up(): void
    {
        $sql = "
            CREATE TABLE user_profiles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL UNIQUE,
                first_name VARCHAR(50),
                last_name VARCHAR(50),
                bio TEXT,
                phone VARCHAR(20),
                address TEXT,
                avatar VARCHAR(255),
                birth_date DATE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                
                INDEX idx_user_id (user_id),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        Database::execute($sql);
    }
    
    public function down(): void
    {
        $sql = "DROP TABLE IF EXISTS user_profiles";
        Database::execute($sql);
    }
}
