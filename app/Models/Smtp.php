<?php
/**
 * SMTP Settings Model
 */

namespace App\Models;

use App\Core\Model;

class Smtp extends Model {
    protected $table = 'smtp_settings';

    public function getDefault() {
        return $this->db->query("SELECT * FROM {$this->table} WHERE is_default = 1 LIMIT 1")->fetch();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC")->fetchAll();
    }

    public function create($data) {
        if ($data['is_default']) {
            $this->db->query("UPDATE {$this->table} SET is_default = 0");
        }
        
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        if (isset($data['is_default']) && $data['is_default']) {
            $this->db->query("UPDATE {$this->table} SET is_default = 0");
        }

        $fields = [];
        foreach (array_keys($data) as $key) {
            $fields[] = "$key = ?";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $values = array_values($data);
        $values[] = $id;
        return $stmt->execute($values);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
