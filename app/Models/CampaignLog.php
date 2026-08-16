<?php
/**
 * Campaign Log Model
 */

namespace App\Models;

use App\Core\Model;

class CampaignLog extends Model {
    protected $table = 'campaign_logs';

    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function logOpen($logId) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'opened', opened_at = NOW() WHERE id = ? AND opened_at IS NULL");
        $stmt->execute([$logId]);
    }

    public function logClick($logId, $url = '') {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'clicked', clicked_at = NOW() WHERE id = ?");
        $stmt->execute([$logId]);

        if (!empty($url)) {
            $stmt = $this->db->prepare("SELECT campaign_id, automation_id, step_id, contact_id FROM {$this->table} WHERE id = ?");
            $stmt->execute([$logId]);
            $log = $stmt->fetch();

            if ($log) {
                $stmt = $this->db->prepare("INSERT INTO campaign_clicks (campaign_id, automation_id, step_id, contact_id, url) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$log['campaign_id'], $log['automation_id'], $log['step_id'], $log['contact_id'], $url]);
            }
        }
    }
}
