<?php
/**
 * Contact Model
 */

namespace App\Models;

use App\Core\Model;
use PDO;

class Contact extends Model {
    protected $table = 'contacts';

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM {$this->table} ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data) {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
        }
        $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_merge(array_values($data), [$id]));
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    /**
     * Safety check: Can this contact receive a marketing email?
     */
    public function isEmailable($id) {
        $contact = $this->find($id);
        return $contact && $contact['status'] === 'active';
    }

    /**
     * Get custom fields for a contact
     * @param int $contactId
     * @return array Associative array of [field_name => value]
     */
    public function getCustomFields($contactId) {
        $sql = "SELECT cf.name, cv.value 
                FROM contact_field_values cv
                JOIN custom_fields cf ON cv.field_id = cf.id
                WHERE cv.contact_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$contactId]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $fields = [];
        foreach ($results as $row) {
            $fields[$row['name']] = $row['value'];
        }
        return $fields;
    }

    /**
     * Save custom fields for a contact
     * @param int $contactId
     * @param array $customFields Associative array of [field_name => value]
     */
    public function saveCustomFields($contactId, $customFields) {
        if (empty($customFields)) return;

        // Get dictionary of field_name to field_id
        $stmt = $this->db->query("SELECT id, name FROM custom_fields");
        $fieldsDict = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $fieldsDict[$row['name']] = $row['id'];
        }

        $insertSql = "INSERT INTO contact_field_values (contact_id, field_id, value) VALUES (?, ?, ?) 
                      ON DUPLICATE KEY UPDATE value = VALUES(value)";
        $insertStmt = $this->db->prepare($insertSql);

        foreach ($customFields as $name => $value) {
            if (isset($fieldsDict[$name])) {
                $insertStmt->execute([$contactId, $fieldsDict[$name], $value]);
            }
        }
    }
}
