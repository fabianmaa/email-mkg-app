<?php
namespace App\Models;

use App\Core\Model;

class Automation extends Model {
    protected $table = 'automations';

    public function getAll() {
        $sql = "SELECT a.* FROM {$this->table} a ORDER BY a.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getSteps($automationId) {
        $stmt = $this->db->prepare("
            SELECT s.*, t.name as template_name 
            FROM automation_steps s
            JOIN templates t ON s.template_id = t.id
            WHERE s.automation_id = ?
            ORDER BY s.step_number ASC
        ");
        $stmt->execute([$automationId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, trigger_type, trigger_value, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['trigger_type'],
            $data['trigger_value'],
            $data['status'] ?? 'active'
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, trigger_type = ?, trigger_value = ?, status = ? WHERE id = ?");
        return $stmt->execute([
            $data['name'],
            $data['trigger_type'],
            $data['trigger_value'],
            $data['status'] ?? 'active',
            $id
        ]);
    }

    public function syncSteps($automationId, $steps) {
        $this->db->prepare("DELETE FROM automation_steps WHERE automation_id = ?")->execute([$automationId]);
        
        $stmt = $this->db->prepare("INSERT INTO automation_steps (automation_id, step_number, template_id, delay_value, delay_unit) VALUES (?, ?, ?, ?, ?)");
        
        $stepNumber = 1;
        foreach ($steps as $step) {
            if (empty($step['template_id'])) continue;
            $stmt->execute([
                $automationId,
                $stepNumber,
                (int)$step['template_id'],
                (int)$step['delay_value'],
                $step['delay_unit']
            ]);
            $stepNumber++;
        }
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Trigger automations based on event
     */
    public function trigger($triggerType, $triggerValue, $contactId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE trigger_type = ? AND trigger_value = ? AND status = 'active'");
        $stmt->execute([$triggerType, $triggerValue]);
        $automations = $stmt->fetchAll();

        if (empty($automations)) return;

        foreach ($automations as $aut) {
            // Find Step 1 of this automation (lowest step_number)
            $stmtStep = $this->db->prepare("SELECT * FROM automation_steps WHERE automation_id = ? ORDER BY step_number ASC LIMIT 1");
            $stmtStep->execute([$aut['id']]);
            $firstStep = $stmtStep->fetch();

            if (!$firstStep) continue; // No steps configured

            // Check if contact has already been queued or received this step
            $check = $this->db->prepare("SELECT COUNT(*) FROM automation_queue WHERE step_id = ? AND contact_id = ? AND status != 'cancelled'");
            $check->execute([$firstStep['id'], $contactId]);
            if ($check->fetchColumn() > 0) {
                continue;
            }

            // Calculate schedule time
            $delay = (int)$firstStep['delay_value'];
            $unit = $firstStep['delay_unit']; // 'minutes', 'hours', 'days'
            
            $scheduledFor = new \DateTime();
            if ($delay > 0) {
                $scheduledFor->modify("+$delay $unit");
            }
            $scheduledStr = $scheduledFor->format('Y-m-d H:i:s');

            // Enqueue Step 1
            $stmtInsert = $this->db->prepare("INSERT INTO automation_queue (automation_id, step_id, contact_id, scheduled_for, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmtInsert->execute([$aut['id'], $firstStep['id'], $contactId, $scheduledStr]);
        }
    }
}
