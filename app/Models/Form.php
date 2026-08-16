<?php
namespace App\Models;

use App\Core\Model;

class Form extends Model {
    protected $table = 'forms';

    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC")->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, list_id, theme_color, button_text, success_message, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'], 
            $data['list_id'], 
            $data['theme_color'], 
            $data['button_text'], 
            $data['success_message'], 
            $data['status']
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, list_id = ?, theme_color = ?, button_text = ?, success_message = ?, status = ? WHERE id = ?");
        $stmt->execute([
            $data['name'], 
            $data['list_id'], 
            $data['theme_color'], 
            $data['button_text'], 
            $data['success_message'], 
            $data['status'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function createWithFields($data, $fields) {
        $id = $this->create([
            'name' => $data['name'],
            'list_id' => $data['list_id'] ? $data['list_id'] : null,
            'theme_color' => $data['theme_color'] ?? '#1877f2',
            'button_text' => $data['button_text'] ?? 'Subscribe',
            'success_message' => $data['success_message'] ?? 'Thank you for subscribing!',
            'status' => $data['status'] ?? 'active'
        ]);

        if ($id && !empty($fields)) {
            $this->saveFields($id, $fields);
        }

        return $id;
    }

    public function updateWithFields($id, $data, $fields) {
        $this->update($id, [
            'name' => $data['name'],
            'list_id' => $data['list_id'] ? $data['list_id'] : null,
            'theme_color' => $data['theme_color'] ?? '#1877f2',
            'button_text' => $data['button_text'] ?? 'Subscribe',
            'success_message' => $data['success_message'] ?? 'Thank you for subscribing!',
            'status' => $data['status'] ?? 'active'
        ]);

        $this->saveFields($id, $fields);
        return true;
    }

    public function saveFields($formId, $fields) {
        $fieldModel = new FormField();
        
        // Clear existing fields
        $stmt = $this->db->prepare("DELETE FROM form_fields WHERE form_id = ?");
        $stmt->execute([$formId]);

        // Insert new fields
        $order = 1;
        foreach ($fields as $field) {
            if (empty($field['field_name'])) continue;
            
            $fieldModel->create([
                'form_id' => $formId,
                'field_name' => $field['field_name'],
                'label_text' => $field['label_text'] ?? $field['field_name'],
                'is_required' => isset($field['is_required']) ? 1 : 0,
                'sort_order' => $order++
            ]);
        }
    }

    public function getWithFields($id) {
        $form = $this->findById($id);
        if ($form) {
            $fieldModel = new FormField();
            $form['fields'] = $fieldModel->getForForm($id);
        }
        return $form;
    }
}
