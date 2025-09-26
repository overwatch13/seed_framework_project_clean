# Database Migration Instructions for GitHub Copilot

When creating database migrations in this PHP MVC framework:

## Create Migration
```bash
php migrate.php create create_table_name
# or
php console migrate:create create_table_name
```

## Migration Template
```php
<?php

/**
 * Migration: CreateTableName
 * Created: 2025-01-01 12:00:00
 */
class CreateTableName
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Run the migration
     */
    public function up(): void
    {
        $sql = "
            CREATE TABLE table_name (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) UNIQUE,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                
                INDEX idx_email (email),
                INDEX idx_status (status),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->execute($sql);
    }

    /**
     * Reverse the migration
     */
    public function down(): void
    {
        $this->db->execute('DROP TABLE IF EXISTS table_name');
    }
}
```

## Common Column Types
- `INT AUTO_INCREMENT PRIMARY KEY` - Primary key
- `VARCHAR(255)` - String field
- `TEXT` - Large text field
- `ENUM('value1', 'value2')` - Enumeration
- `BOOLEAN DEFAULT FALSE` - Boolean field
- `DECIMAL(10,2)` - Decimal numbers
- `TIMESTAMP` - Date/time field
- `JSON` - JSON data (MySQL 5.7+)

## Foreign Key Constraints
```sql
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
```

## Index Types
- `INDEX idx_column (column)` - Regular index
- `UNIQUE KEY unique_column (column)` - Unique constraint
- `FULLTEXT idx_search (title, content)` - Full-text search

## Alter Table Operations
```php
public function up(): void
{
    // Add column
    $this->db->execute('ALTER TABLE users ADD COLUMN phone VARCHAR(20) AFTER email');
    
    // Modify column
    $this->db->execute('ALTER TABLE users MODIFY COLUMN name VARCHAR(100) NOT NULL');
    
    // Add index
    $this->db->execute('ALTER TABLE users ADD INDEX idx_phone (phone)');
}

public function down(): void
{
    $this->db->execute('ALTER TABLE users DROP INDEX idx_phone');
    $this->db->execute('ALTER TABLE users DROP COLUMN phone');
}
```
