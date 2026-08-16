<?php
namespace App\Models;

use App\Core\Model;
use App\Services\Mailer;
use App\Models\CampaignLog;

class AutomationQueue extends Model {
    protected $table = 'automation_queue';

    public function getPending($limit = 50) {
        $sql = "SELECT aq.id as queue_id, aq.automation_id, aq.step_id, aq.contact_id, 
                       s.template_id, s.step_number, t.subject, t.content_html, 
                       c.email, c.unsubscribe_token, c.first_name, c.last_name, c.status as contact_status
                FROM {$this->table} aq
                JOIN automation_steps s ON aq.step_id = s.id
                JOIN templates t ON s.template_id = t.id
                JOIN contacts c ON aq.contact_id = c.id
                WHERE aq.status = 'pending' AND aq.scheduled_for <= NOW()
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function processPendingBatch($limit = 50) {
        $items = $this->getPending($limit);
        if (empty($items)) return 0;

        $logModel = new CampaignLog();
        $mailer = new Mailer();

        // Mark as sending
        $ids = array_column($items, 'queue_id');
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'sending' WHERE id IN ($placeholders)");
        $stmt->execute($ids);

        $sentCount = 0;

        foreach ($items as $item) {
            // Check if contact is still active
            if ($item['contact_status'] !== 'active') {
                $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'cancelled', error_message = 'Contact is not active', processed_at = NOW() WHERE id = ?");
                $stmt->execute([$item['queue_id']]);
                continue;
            }

            // Create Log entry (linked to automation and step)
            $logId = $logModel->create([
                'automation_id' => $item['automation_id'],
                'step_id' => $item['step_id'],
                'contact_id' => $item['contact_id'],
                'status' => 'sent'
            ]);

            try {
                // Send email
                $mailer->send(
                    $item['email'],
                    $item['subject'],
                    $item['content_html'],
                    $item,
                    $logId
                );

                // Update current queue status
                $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'sent', processed_at = NOW() WHERE id = ?");
                $stmt->execute([$item['queue_id']]);
                $sentCount++;

                // Cascade: Schedule next step if it exists
                $stmtNext = $this->db->prepare("
                    SELECT * FROM automation_steps 
                    WHERE automation_id = ? AND step_number > ? 
                    ORDER BY step_number ASC LIMIT 1
                ");
                $stmtNext->execute([$item['automation_id'], $item['step_number']]);
                $nextStep = $stmtNext->fetch();

                if ($nextStep) {
                    // Check if contact already enqueued/received this next step
                    $check = $this->db->prepare("SELECT COUNT(*) FROM automation_queue WHERE step_id = ? AND contact_id = ? AND status != 'cancelled'");
                    $check->execute([$nextStep['id'], $item['contact_id']]);
                    if ($check->fetchColumn() == 0) {
                        $delay = (int)$nextStep['delay_value'];
                        $unit = $nextStep['delay_unit'];
                        
                        $scheduledFor = new \DateTime();
                        if ($delay > 0) {
                            $scheduledFor->modify("+$delay $unit");
                        }
                        $scheduledStr = $scheduledFor->format('Y-m-d H:i:s');
                        
                        $stmtInsert = $this->db->prepare("INSERT INTO automation_queue (automation_id, step_id, contact_id, scheduled_for, status) VALUES (?, ?, ?, ?, 'pending')");
                        $stmtInsert->execute([$item['automation_id'], $nextStep['id'], $item['contact_id'], $scheduledStr]);
                    }
                }

            } catch (\Exception $e) {
                // Update queue status on failure
                $stmt = $this->db->prepare("UPDATE {$this->table} SET status = 'failed', error_message = ?, processed_at = NOW() WHERE id = ?");
                $stmt->execute([$e->getMessage(), $item['queue_id']]);
            }
        }

        return $sentCount;
    }
}
