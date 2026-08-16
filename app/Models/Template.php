<?php
/**
 * Template Model
 */

namespace App\Models;

use App\Core\Model;

class Template extends Model {
    protected $table = 'templates';

    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, subject, content_html) VALUES (?, ?, ?)");
        $stmt->execute([$data['name'], $data['subject'], $data['content_html']]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, subject = ?, content_html = ? WHERE id = ?");
        $stmt->execute([$data['name'], $data['subject'], $data['content_html'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
    }
}
