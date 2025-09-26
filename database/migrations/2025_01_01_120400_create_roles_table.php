<?php
declare(strict_types=1);

use App\Core\Database;

/**
 * Create roles and user_roles tables
 */
class CreateRolesTable
{
    public function up(): void
    {
        // Create roles table
        $rolesSql = "
            CREATE TABLE roles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL UNIQUE,
                display_name VARCHAR(100),
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                
                INDEX idx_name (name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        Database::execute($rolesSql);
        
        // Create pivot table for user-role relationships
        $userRolesSql = "
            CREATE TABLE user_roles (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                role_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                
                UNIQUE KEY unique_user_role (user_id, role_id),
                INDEX idx_user_id (user_id),
                INDEX idx_role_id (role_id),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        Database::execute($userRolesSql);
        
        // Insert default roles
        $defaultRoles = [
            ['name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Full system access'],
            ['name' => 'user', 'display_name' => 'User', 'description' => 'Regular user access'],
            ['name' => 'moderator', 'display_name' => 'Moderator', 'description' => 'Content moderation access']
        ];
        
        foreach ($defaultRoles as $role) {
            Database::insert('roles', $role);
        }
    }
    
    public function down(): void
    {
        Database::execute("DROP TABLE IF EXISTS user_roles");
        Database::execute("DROP TABLE IF EXISTS roles");
    }
}
