<?php
/**
 * Audit Fixes Migration Script
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/Core/Database.php';

use App\Core\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    echo "Starting Audit Fixes Migration...\n";

    // 1. Add indexes to campaign_logs
    echo "Adding indexes to campaign_logs...\n";
    $db->exec("ALTER TABLE campaign_logs 
        ADD INDEX IF NOT EXISTS `idx_campaign_status` (`campaign_id`, `status`),
        ADD INDEX IF NOT EXISTS `idx_opened_at` (`opened_at`),
        ADD INDEX IF NOT EXISTS `idx_clicked_at` (`clicked_at`)
    ");

    // 2. Add index to contacts status
    echo "Adding index to contacts status...\n";
    $db->exec("ALTER TABLE contacts 
        ADD INDEX IF NOT EXISTS `idx_status` (`status`),
        ADD INDEX IF NOT EXISTS `idx_unsub_token` (`unsubscribe_token`)
    ");

    echo "Migration completed successfully!\n";
    
} catch (Exception $e) {
    die("Migration failed: " . $e->getMessage());
}
