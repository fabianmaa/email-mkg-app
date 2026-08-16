<?php
/**
 * Tag Model
 */

namespace App\Models;

use App\Core\Model;

class Tag extends Model {
    protected $table = 'tags';

    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY name ASC")->fetchAll();
    }

    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name) VALUES (?)");
        $stmt->execute([$name]);
        return $this->db->lastInsertId();
    }

    public function attachToContact($contact_id, $tag_id) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO contact_tags (contact_id, tag_id) VALUES (?, ?)");
        $stmt->execute([$contact_id, $tag_id]);

        try {
            $automationModel = new \App\Models\Automation();
            $automationModel->trigger('tag_added', $tag_id, $contact_id);
        } catch (\Exception $e) { }
    }

    public function getForContact($contact_id) {
        $sql = "SELECT t.* FROM tags t 
                JOIN contact_tags ct ON t.id = ct.tag_id 
                WHERE ct.contact_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$contact_id]);
        return $stmt->fetchAll();
    }
}
