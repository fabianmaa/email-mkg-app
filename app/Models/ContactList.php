<?php
/**
 * ContactList Model
 */

namespace App\Models;

use App\Core\Model;

class ContactList extends Model {
    protected $table = 'lists';

    public function getAll() {
        return $this->db->query("SELECT * FROM {$this->table} ORDER BY name ASC")->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, description) VALUES (?, ?)");
        $stmt->execute([$data['name'], $data['description'] ?? '']);
        return $this->db->lastInsertId();
    }

    public function addContact($list_id, $contact_id) {
        $stmt = $this->db->prepare("INSERT IGNORE INTO list_contacts (list_id, contact_id) VALUES (?, ?)");
        $stmt->execute([$list_id, $contact_id]);

        try {
            $stmt = $this->db->prepare("SELECT status FROM contacts WHERE id = ?");
            $stmt->execute([$contact_id]);
            $status = $stmt->fetchColumn();
            
            if ($status === 'active') {
                $automationModel = new \App\Models\Automation();
                $automationModel->trigger('list_join', $list_id, $contact_id);
            }
        } catch (\Exception $e) { }
    }

    public function removeContact($list_id, $contact_id) {
        $stmt = $this->db->prepare("DELETE FROM list_contacts WHERE list_id = ? AND contact_id = ?");
        $stmt->execute([$list_id, $contact_id]);
    }

    public function getNonContacts($list_id) {
        $stmt = $this->db->prepare("SELECT * FROM contacts WHERE id NOT IN (SELECT contact_id FROM list_contacts WHERE list_id = ?)");
        $stmt->execute([$list_id]);
        return $stmt->fetchAll();
    }

    public function getContacts($list_id, $status = null) {
        $sql = "SELECT c.* FROM contacts c 
                JOIN list_contacts lc ON c.id = lc.contact_id 
                WHERE lc.list_id = ?";
        
        $params = [$list_id];
        if ($status) {
            $sql .= " AND c.status = ?";
            $params[] = $status;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
    }
}
