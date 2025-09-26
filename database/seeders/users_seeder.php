<?php

/**
 * Users Table Seeder
 * 
 * Seeds sample user data for development and testing
 */
class UsersSeeder
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Run the seeder
     */
    public function run(): void
    {
        // Check if users already exist
        $existing = $this->db->fetchOne("SELECT COUNT(*) as count FROM users");
        if ($existing['count'] > 0) {
            echo "Users table already has data, skipping seeding.\n";
            return;
        }

        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'email_verified_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'email_verified_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'email_verified_at' => null
            ]
        ];

        foreach ($users as $user) {
            $this->db->execute(
                "INSERT INTO users (name, email, password, email_verified_at) VALUES (?, ?, ?, ?)",
                [$user['name'], $user['email'], $user['password'], $user['email_verified_at']]
            );
            echo "Created user: {$user['email']}\n";
        }

        echo "Users seeded successfully!\n";
    }
}
