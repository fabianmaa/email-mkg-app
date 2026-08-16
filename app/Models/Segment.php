<?php
namespace App\Models;

use App\Core\Model;

class Segment extends Model {
    protected $table = 'segments';

    public function getAll() {
        $sql = "SELECT s.*, l.name as list_name 
                FROM {$this->table} s 
                LEFT JOIN lists l ON s.list_id = l.id 
                ORDER BY s.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getForList($listId) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE list_id = ? OR list_id IS NULL ORDER BY name ASC");
        $stmt->execute([$listId]);
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO {$this->table} (name, list_id, match_type) VALUES (?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['list_id'] ? $data['list_id'] : null,
            $data['match_type'] ?? 'all'
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET name = ?, list_id = ?, match_type = ? WHERE id = ?");
        return $stmt->execute([
            $data['name'],
            $data['list_id'] ? $data['list_id'] : null,
            $data['match_type'] ?? 'all',
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getRules($segmentId) {
        $stmt = $this->db->prepare("SELECT * FROM segment_rules WHERE segment_id = ? ORDER BY id ASC");
        $stmt->execute([$segmentId]);
        return $stmt->fetchAll();
    }

    public function saveRules($segmentId, $rules) {
        // Clear existing rules
        $stmt = $this->db->prepare("DELETE FROM segment_rules WHERE segment_id = ?");
        $stmt->execute([$segmentId]);

        if (empty($rules)) return;

        // Insert new rules
        $stmt = $this->db->prepare("INSERT INTO segment_rules (segment_id, field_name, operator, value) VALUES (?, ?, ?, ?)");
        foreach ($rules as $r) {
            if (empty($r['field_name'])) continue;
            $stmt->execute([
                $segmentId,
                $r['field_name'],
                $r['operator'] ?? 'equals',
                $r['value'] ?? ''
            ]);
        }
    }

    public function getContacts($segmentId) {
        $segment = $this->find($segmentId);
        if (!$segment) return [];

        $rules = $this->getRules($segmentId);
        return $this->queryContacts($segment['list_id'], $segment['match_type'], $rules);
    }

    public function queryContacts($listId, $matchType, $rules) {
        $build = $this->buildSQL($listId, $matchType, $rules);
        $stmt = $this->db->prepare($build['sql']);
        $stmt->execute($build['params']);
        return $stmt->fetchAll();
    }

    public function buildSQL($listId, $matchType, $rules) {
        $sql = "SELECT DISTINCT c.* FROM contacts c";
        $joins = "";
        $whereClauses = [];
        $params = [];

        if ($listId) {
            $joins .= " JOIN list_contacts lc ON c.id = lc.contact_id";
            $whereClauses[] = "lc.list_id = ?";
            $params[] = $listId;
        }

        // Only active contacts
        $whereClauses[] = "c.status = 'active'";

        $ruleClauses = [];
        $coreFieldsList = ['email', 'first_name', 'last_name', 'phone', 'company', 'job_title', 'country', 'city', 'status'];

        foreach ($rules as $rule) {
            $field = $rule['field_name'] ?? '';
            $op = $rule['operator'] ?? 'equals';
            $val = $rule['value'] ?? '';

            if (empty($field)) continue;

            $clause = "";
            $operatorSql = "=";
            $paramValue = $val;

            switch ($op) {
                case 'equals':
                    $operatorSql = "=";
                    break;
                case 'not_equals':
                    $operatorSql = "!=";
                    break;
                case 'contains':
                    $operatorSql = "LIKE";
                    $paramValue = "%" . $val . "%";
                    break;
                case 'not_contains':
                    $operatorSql = "NOT LIKE";
                    $paramValue = "%" . $val . "%";
                    break;
                case 'starts_with':
                    $operatorSql = "LIKE";
                    $paramValue = $val . "%";
                    break;
                case 'ends_with':
                    $operatorSql = "LIKE";
                    $paramValue = "%" . $val;
                    break;
                case 'greater_than':
                    $operatorSql = ">";
                    break;
                case 'less_than':
                    $operatorSql = "<";
                    break;
                case 'is_empty':
                    $operatorSql = "IS NULL";
                    break;
                case 'is_not_empty':
                    $operatorSql = "IS NOT NULL";
                    break;
            }

            if (in_array($field, $coreFieldsList)) {
                if ($op === 'is_empty') {
                    $clause = "(c.{$field} IS NULL OR c.{$field} = '')";
                } elseif ($op === 'is_not_empty') {
                    $clause = "(c.{$field} IS NOT NULL AND c.{$field} != '')";
                } else {
                    $clause = "c.{$field} {$operatorSql} ?";
                    $params[] = $paramValue;
                }
            } elseif ($field === 'tags') {
                if ($op === 'equals') {
                    $clause = "c.id IN (SELECT ct.contact_id FROM contact_tags ct WHERE ct.tag_id = ?)";
                    $params[] = $val;
                } elseif ($op === 'not_equals') {
                    $clause = "c.id NOT IN (SELECT ct.contact_id FROM contact_tags ct WHERE ct.tag_id = ?)";
                    $params[] = $val;
                }
            } else {
                // Custom EAV field
                if ($op === 'is_empty') {
                    $clause = "c.id NOT IN (SELECT cfv.contact_id FROM contact_field_values cfv JOIN custom_fields cf ON cfv.field_id = cf.id WHERE cf.name = ? AND cfv.value != '')";
                    $params[] = $field;
                } elseif ($op === 'is_not_empty') {
                    $clause = "c.id IN (SELECT cfv.contact_id FROM contact_field_values cfv JOIN custom_fields cf ON cfv.field_id = cf.id WHERE cf.name = ? AND cfv.value != '')";
                    $params[] = $field;
                } else {
                    $clause = "c.id IN (SELECT cfv.contact_id FROM contact_field_values cfv JOIN custom_fields cf ON cfv.field_id = cf.id WHERE cf.name = ? AND cfv.value {$operatorSql} ?)";
                    $params[] = $field;
                    $params[] = $paramValue;
                }
            }

            if ($clause) {
                $ruleClauses[] = $clause;
            }
        }

        if (!empty($ruleClauses)) {
            $connector = ($matchType === 'any') ? ' OR ' : ' AND ';
            $whereClauses[] = '(' . implode($connector, $ruleClauses) . ')';
        }

        $sql = $sql . $joins;
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(" AND ", $whereClauses);
        }

        return ['sql' => $sql, 'params' => $params];
    }
}
