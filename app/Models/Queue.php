<?php
/**
 * Queue Model
 */

namespace App\Models;

use App\Core\Database;

class Queue {
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Add multiple records to the mail queue
     */
    public function bulkAdd($campaignId, $contacts) {
        $sql = "INSERT INTO mail_queue (campaign_id, contact_id, status) VALUES ";
        $values = [];
        $params = [];

        foreach ($contacts as $contact) {
            $values[] = "(?, ?, 'pending')";
            $params[] = $campaignId;
            $params[] = $contact['id'];
        }

        if (empty($values)) return 0;

        $sql .= implode(', ', $values);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Get pending items to process
     */
    public function getNextBatch($limit = 50) {
        $stmt = $this->db->prepare("
            SELECT 
                q.id as queue_id, q.campaign_id, q.contact_id, q.status as queue_status,
                c.email, c.first_name, c.last_name, c.unsubscribe_token,
                t.subject, t.content_html
            FROM mail_queue q
            JOIN contacts c ON q.contact_id = c.id
            JOIN campaigns camp ON q.campaign_id = camp.id
            JOIN templates t ON camp.template_id = t.id
            WHERE q.status = 'pending'
            AND (camp.scheduled_for IS NULL OR camp.scheduled_for <= CURRENT_TIMESTAMP)
            ORDER BY q.created_at ASC
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Mark items as sending
     */
    public function markAsSending($ids) {
        if (empty($ids)) return;
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $sql = "UPDATE mail_queue SET status = 'sending' WHERE id IN ($in)";
        $this->db->prepare($sql)->execute($ids);
    }

    /**
     * Update individual item status
     */
    public function updateStatus($id, $status, $errorMessage = null) {
        $sql = "UPDATE mail_queue SET status = ?, error_message = ?, processed_at = CURRENT_TIMESTAMP WHERE id = ?";
        $this->db->prepare($sql)->execute([$status, $errorMessage, $id]);
    }

    /**
     * Get queue progress for a campaign
     */
    public function getProgress($campaignId) {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'sending' THEN 1 ELSE 0 END) as sending
                FROM mail_queue 
                WHERE campaign_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$campaignId]);
        return $stmt->fetch();
    }

    /**
     * Check if a campaign has finished sending
     */
    public function isCampaignFinished($campaignId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM mail_queue WHERE campaign_id = ? AND status IN ('pending', 'sending')");
        $stmt->execute([$campaignId]);
        return $stmt->fetchColumn() == 0;
    }
}
