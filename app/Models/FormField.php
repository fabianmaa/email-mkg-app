<?php
namespace App\Models;

use App\Core\Model;

class FormField extends Model {
    protected $table = 'form_fields';

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (form_id, field_name, label_text, is_required, sort_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['form_id'], 
            $data['field_name'], 
            $data['label_text'], 
            $data['is_required'], 
            $data['sort_order']
        ]);
        return $this->db->lastInsertId();
    }

    public function getForForm($formId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE form_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$formId]);
        return $stmt->fetchAll();
    }
}
