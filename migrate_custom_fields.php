<?php
define('ROOT_PATH', __DIR__);
require 'config/config.php';
require 'app/Core/Database.php';

try {
    $db = \App\Core\Database::getInstance()->getConnection();
    
    // Add columns to contacts if they don't exist
    $stmt = $db->query("SHOW COLUMNS FROM contacts LIKE 'phone'");
    if ($stmt->rowCount() == 0) {
        $db->exec("ALTER TABLE contacts ADD COLUMN phone VARCHAR(50) DEFAULT NULL AFTER last_name");
        $db->exec("ALTER TABLE contacts ADD COLUMN company VARCHAR(100) DEFAULT NULL AFTER phone");
        $db->exec("ALTER TABLE contacts ADD COLUMN job_title VARCHAR(100) DEFAULT NULL AFTER company");
        $db->exec("ALTER TABLE contacts ADD COLUMN country VARCHAR(100) DEFAULT NULL AFTER job_title");
        $db->exec("ALTER TABLE contacts ADD COLUMN city VARCHAR(100) DEFAULT NULL AFTER country");
        echo "Added core fields to contacts.\n";
    }
    
    // Create custom_fields table
    $db->exec("CREATE TABLE IF NOT EXISTS custom_fields (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE,
        label VARCHAR(100) NOT NULL,
        type ENUM('text', 'number', 'date', 'boolean') DEFAULT 'text',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Created custom_fields table.\n";
    
    // Create contact_field_values table
    $db->exec("CREATE TABLE IF NOT EXISTS contact_field_values (
        contact_id INT UNSIGNED NOT NULL,
        field_id INT UNSIGNED NOT NULL,
        value TEXT,
        PRIMARY KEY (contact_id, field_id),
        FOREIGN KEY (contact_id) REFERENCES contacts(id) ON DELETE CASCADE,
        FOREIGN KEY (field_id) REFERENCES custom_fields(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    echo "Created contact_field_values table.\n";
    
    echo "DB Migration completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
