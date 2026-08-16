<?php
define('ROOT_PATH', __DIR__);
require 'config/config.php';
require 'app/Core/Database.php';

$db = \App\Core\Database::getInstance()->getConnection();

try {
    $db->exec("DROP TABLE IF EXISTS form_submissions;");
    $db->exec("DROP TABLE IF EXISTS form_fields;");
    $db->exec("DROP TABLE IF EXISTS forms;");

    $db->exec("
        CREATE TABLE forms (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            list_id INT UNSIGNED NULL,
            theme_color VARCHAR(50) DEFAULT '#1877f2',
            button_text VARCHAR(100) DEFAULT 'Subscribe',
            success_message TEXT NULL,
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (list_id) REFERENCES lists(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $db->exec("
        CREATE TABLE form_fields (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            form_id INT UNSIGNED NOT NULL,
            field_name VARCHAR(100) NOT NULL,
            label_text VARCHAR(255) NOT NULL,
            is_required TINYINT(1) DEFAULT 0,
            sort_order INT DEFAULT 0,
            FOREIGN KEY (form_id) REFERENCES forms(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    echo "Forms tables created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
