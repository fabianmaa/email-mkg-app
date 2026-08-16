<?php
/**
 * Background Queue Worker
 * Run this script via CLI: php bin/cron.php
 */

// Define Root Path
define('ROOT_PATH', dirname(__DIR__));

// Autoload (Simple inclusion for this architecture)
require_once ROOT_PATH . '/app/Core/Database.php';
require_once ROOT_PATH . '/app/Core/Model.php';
require_once ROOT_PATH . '/app/Models/Queue.php';
require_once ROOT_PATH . '/app/Models/Smtp.php';
require_once ROOT_PATH . '/app/Models/Campaign.php';
require_once ROOT_PATH . '/app/Models/CampaignLog.php';
require_once ROOT_PATH . '/app/Services/Mailer.php';

use App\Models\Queue;
use App\Models\Campaign;
use App\Models\CampaignLog;
use App\Services\Mailer;

echo "[" . date('Y-m-d H:i:s') . "] Starting Queue Worker...\n";

$queueModel = new Queue();
$campaignModel = new Campaign();
$logModel = new CampaignLog();
$mailer = new Mailer();

// 1. Get Batch of pending emails
$batchSize = 50;
$items = $queueModel->getNextBatch($batchSize);

if (empty($items)) {
    echo "[" . date('Y-m-d H:i:s') . "] No pending emails in regular queue.\n";
} else {
    echo "[" . date('Y-m-d H:i:s') . "] Processing " . count($items) . " regular emails...\n";

    // 2. Mark as 'sending' to avoid double sends
    $ids = array_column($items, 'queue_id');
    $queueModel->markAsSending($ids);

    foreach ($items as $item) {
        echo "  - Sending to: " . $item['email'] . "... ";
        
        // Create Log Entry
        $logId = $logModel->create([
            'campaign_id' => $item['campaign_id'],
            'contact_id' => $item['contact_id'],
            'status' => 'sent'
        ]);

        try {
            // Send Email
            $mailer->send(
                $item['email'],
                $item['subject'],
                $item['content_html'],
                $item, // Pasamos todos los campos del contacto
                $logId
            );

            // Update Queue
            $queueModel->updateStatus($item['queue_id'], 'sent');
            echo "OK\n";

        } catch (\Exception $e) {
            $queueModel->updateStatus($item['queue_id'], 'failed', $e->getMessage());
            echo "FAILED: " . $e->getMessage() . "\n";
        }
    }

    // 3. Final Check: Update Campaign statuses
    // If a campaign has no more pending/sending emails, mark as 'sent'
    $processedCampaigns = array_unique(array_column($items, 'campaign_id'));
    foreach ($processedCampaigns as $cId) {
        if ($queueModel->isCampaignFinished($cId)) {
            $campaignModel->updateStatus($cId, 'sent');
            echo "[" . date('Y-m-d H:i:s') . "] Campaign #$cId finished processing.\n";
        } else {
            // Still sending
            $campaignModel->updateStatus($cId, 'sending');
        }
    }
}

// 4. Process Automation Queue
echo "[" . date('Y-m-d H:i:s') . "] Checking Automation Queue...\n";
require_once ROOT_PATH . '/app/Models/AutomationQueue.php';
require_once ROOT_PATH . '/app/Models/Automation.php';
$automationQueue = new \App\Models\AutomationQueue();
$sentAutomations = $automationQueue->processPendingBatch(50);
if ($sentAutomations > 0) {
    echo "[" . date('Y-m-d H:i:s') . "] Sent $sentAutomations automation emails.\n";
} else {
    echo "[" . date('Y-m-d H:i:s') . "] No pending automation emails processed.\n";
}

echo "[" . date('Y-m-d H:i:s') . "] Worker finished.\n";
