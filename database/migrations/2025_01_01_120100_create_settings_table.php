<?php

/**
 * Migration: CreateSettingsTable
 * Created: 2025-01-01 12:01:00
 */
class CreateSettingsTable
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
            CREATE TABLE settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                key_name VARCHAR(100) NOT NULL UNIQUE,
                value TEXT,
                description VARCHAR(255),
                type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
                is_public BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                
                INDEX idx_key_name (key_name),
                INDEX idx_is_public (is_public)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ";
        
        $this->db->execute($sql);
    }

    /**
     * Reverse the migration
     */
    public function down(): void
    {
        $this->db->execute('DROP TABLE IF EXISTS settings');
    }
}
