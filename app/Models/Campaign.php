<?php
/**
 * Campaign Model
 */

namespace App\Models;

use App\Core\Model;

class Campaign extends Model {
    protected $table = 'campaigns';

    public function getAll() {
        $sql = "SELECT c.*, t.name as template_name, l.name as list_name 
                FROM campaigns c 
                LEFT JOIN templates t ON c.template_id = t.id 
                LEFT JOIN lists l ON c.list_id = l.id 
                ORDER BY c.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, template_id, list_id, segment_id, status) VALUES (?, ?, ?, ?, 'draft')");
        $stmt->execute([$data['name'], $data['template_id'], $data['list_id'], $data['segment_id']]);
        return $this->db->lastInsertId();
    }

    public function updateStatus($id, $status, $scheduled_for = null) {
        if ($scheduled_for) {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET status = ?, sent_at = ?, scheduled_for = ? WHERE id = ?");
            $sent_at = ($status === 'sent') ? date('Y-m-d H:i:s') : null;
            $stmt->execute([$status, $sent_at, $scheduled_for, $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET status = ?, sent_at = ? WHERE id = ?");
            $sent_at = ($status === 'sent') ? date('Y-m-d H:i:s') : null;
            $stmt->execute([$status, $sent_at, $id]);
        }
    }

    public function getStats($id) {
        $stats = [
            'sent' => 0,
            'opened' => 0,
            'clicked' => 0,
            'open_rate' => 0,
            'click_rate' => 0
        ];

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM campaign_logs WHERE campaign_id = ?");
        $stmt->execute([$id]);
        $stats['sent'] = $stmt->fetchColumn();

        if ($stats['sent'] > 0) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM campaign_logs WHERE campaign_id = ? AND status IN ('opened', 'clicked')");
            $stmt->execute([$id]);
            $stats['opened'] = $stmt->fetchColumn();

            $stmt = $this->db->prepare("SELECT COUNT(*) FROM campaign_logs WHERE campaign_id = ? AND status = 'clicked'");
            $stmt->execute([$id]);
            $stats['clicked'] = $stmt->fetchColumn();

            $stats['open_rate'] = round(($stats['opened'] / $stats['sent']) * 100, 1);
            $stats['click_rate'] = round(($stats['clicked'] / $stats['sent']) * 100, 1);
        }

        return $stats;
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, template_id = ?, list_id = ?, segment_id = ? WHERE id = ?");
        $stmt->execute([$data['name'], $data['template_id'], $data['list_id'], $data['segment_id'], $id]);
    }

    public function delete($id) {
        // Borrar estadísticas y cola asociadas primero para evitar problemas relacionales
        $this->db->prepare("DELETE FROM campaign_logs WHERE campaign_id = ?")->execute([$id]);
        $this->db->prepare("DELETE FROM mail_queue WHERE campaign_id = ?")->execute([$id]);
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
    }
}
