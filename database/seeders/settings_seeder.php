<?php

/**
 * Settings Table Seeder
 * 
 * Seeds default application settings
 */
class SettingsSeeder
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
        // Check if settings already exist
        $existing = $this->db->fetchOne("SELECT COUNT(*) as count FROM settings");
        if ($existing['count'] > 0) {
            echo "Settings table already has data, skipping seeding.\n";
            return;
        }

        $settings = [
            [
                'key_name' => 'app_name',
                'value' => 'PHP MVC Framework',
                'description' => 'Application name displayed in the UI',
                'type' => 'string',
                'is_public' => true
            ],
            [
                'key_name' => 'app_version',
                'value' => '1.0.0',
                'description' => 'Current application version',
                'type' => 'string',
                'is_public' => true
            ],
            [
                'key_name' => 'maintenance_mode',
                'value' => 'false',
                'description' => 'Enable/disable maintenance mode',
                'type' => 'boolean',
                'is_public' => false
            ],
            [
                'key_name' => 'max_upload_size',
                'value' => '10485760',
                'description' => 'Maximum file upload size in bytes (10MB)',
                'type' => 'integer',
                'is_public' => false
            ],
            [
                'key_name' => 'allowed_file_types',
                'value' => '["jpg", "jpeg", "png", "gif", "pdf", "doc", "docx"]',
                'description' => 'Allowed file types for uploads',
                'type' => 'json',
                'is_public' => false
            ],
            [
                'key_name' => 'contact_email',
                'value' => 'admin@example.com',
                'description' => 'Contact email for the application',
                'type' => 'string',
                'is_public' => true
            ]
        ];

        foreach ($settings as $setting) {
            $this->db->execute(
                "INSERT INTO settings (key_name, value, description, type, is_public) VALUES (?, ?, ?, ?, ?)",
                [
                    $setting['key_name'],
                    $setting['value'],
                    $setting['description'],
                    $setting['type'],
                    $setting['is_public']
                ]
            );
            echo "Created setting: {$setting['key_name']}\n";
        }

        echo "Settings seeded successfully!\n";
    }
}
