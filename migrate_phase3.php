<?php
/**
 * Phase 3 Migration Script
 * Use this to update the database for Intelligence & Hygiene features.
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    echo "Starting Phase 3 Migration...\n";

    // 1. Update contacts table
    // Add pending to status enum (First we need to change it to VARCHAR then back or just use a specific ALTER on MySQL)
    echo "Updating contacts status field and adding tokens...\n";
    
    // MySQL specific ALTER to add tokens
    $db->exec("ALTER TABLE contacts 
        ADD COLUMN IF NOT EXISTS `verification_token` VARCHAR(100) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS `unsubscribe_token` VARCHAR(100) DEFAULT NULL,
        MODIFY COLUMN `status` ENUM('active', 'pending', 'unsubscribed', 'bounced', 'complained') DEFAULT 'active'");

    // Generate tokens for existing contacts if they don't have one (for unsubscribe)
    echo "Generating tokens for existing contacts...\n";
    $contacts = $db->query("SELECT id FROM contacts WHERE unsubscribe_token IS NULL")->fetchAll();
    foreach ($contacts as $c) {
        $token = bin2hex(random_bytes(16));
        $db->prepare("UPDATE contacts SET unsubscribe_token = ? WHERE id = ?")->execute([$token, $c['id']]);
    }

    echo "Migration completed successfully!\n";
    
} catch (Exception $e) {
    die("Migration failed: " . $e->getMessage());
}
