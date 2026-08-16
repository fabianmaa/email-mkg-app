<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Segment;
use App\Models\ContactList;
use App\Models\CustomField;
use App\Models\Tag;

class SegmentsController extends Controller {
    protected $segmentModel;

    public function __construct() {
        $this->segmentModel = new Segment();
    }

    public function index() {
        $segments = $this->segmentModel->getAll();
        
        // Enrich segments with matching contact counts
        foreach ($segments as &$s) {
            $s['contact_count'] = count($this->segmentModel->getContacts($s['id']));
        }

        $this->render('segments/index', [
            'page_title' => 'Segments Builder',
            'segments' => $segments
        ]);
    }

    public function create() {
        $listModel = new ContactList();
        $customFieldModel = new CustomField();
        $tagModel = new Tag();

        $this->render('segments/create', [
            'page_title' => 'Create Segment',
            'lists' => $listModel->getAll(),
            'customFields' => $customFieldModel->getAll(),
            'tags' => $tagModel->getAll()
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'list_id' => $_POST['list_id'] ? (int)$_POST['list_id'] : null,
                'match_type' => $_POST['match_type'] ?? 'all'
            ];

            if (empty($data['name'])) {
                $_SESSION['flash_error'] = "Segment name is required.";
                $this->redirect('index.php?route=segments/create');
            }

            $segmentId = $this->segmentModel->create($data);

            if ($segmentId) {
                // Save rules
                $rules = [];
                if (!empty($_POST['rules']) && is_array($_POST['rules'])) {
                    foreach ($_POST['rules'] as $rule) {
                        if (!empty($rule['field_name'])) {
                            $rules[] = [
                                'field_name' => $rule['field_name'],
                                'operator' => $rule['operator'] ?? 'equals',
                                'value' => $rule['value'] ?? ''
                            ];
                        }
                    }
                }
                $this->segmentModel->saveRules($segmentId, $rules);

                $_SESSION['flash_success'] = "Segment created successfully.";
                $this->redirect('index.php?route=segments');
            } else {
                $_SESSION['flash_error'] = "Error saving segment.";
                $this->redirect('index.php?route=segments/create');
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=segments');

        $segment = $this->segmentModel->find($id);
        if (!$segment) {
            $_SESSION['flash_error'] = "Segment not found.";
            $this->redirect('index.php?route=segments');
        }

        $listModel = new ContactList();
        $customFieldModel = new CustomField();
        $tagModel = new Tag();

        $this->render('segments/edit', [
            'page_title' => 'Edit Segment',
            'segment' => $segment,
            'rules' => $this->segmentModel->getRules($id),
            'lists' => $listModel->getAll(),
            'customFields' => $customFieldModel->getAll(),
            'tags' => $tagModel->getAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if (!$id) $this->redirect('index.php?route=segments');

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'list_id' => $_POST['list_id'] ? (int)$_POST['list_id'] : null,
                'match_type' => $_POST['match_type'] ?? 'all'
            ];

            if (empty($data['name'])) {
                $_SESSION['flash_error'] = "Segment name is required.";
                $this->redirect('index.php?route=segments/edit&id=' . $id);
            }

            if ($this->segmentModel->update($id, $data)) {
                // Save rules
                $rules = [];
                if (!empty($_POST['rules']) && is_array($_POST['rules'])) {
                    foreach ($_POST['rules'] as $rule) {
                        if (!empty($rule['field_name'])) {
                            $rules[] = [
                                'field_name' => $rule['field_name'],
                                'operator' => $rule['operator'] ?? 'equals',
                                'value' => $rule['value'] ?? ''
                            ];
                        }
                    }
                }
                $this->segmentModel->saveRules($id, $rules);

                $_SESSION['flash_success'] = "Segment updated successfully.";
            } else {
                $_SESSION['flash_error'] = "Error updating segment.";
            }

            $this->redirect('index.php?route=segments');
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->segmentModel->delete($id);
            $_SESSION['flash_success'] = "Segment deleted successfully.";
        }
        $this->redirect('index.php?route=segments');
    }

    /**
     * AJAX action to preview matching contacts on-the-fly
     */
    public function preview() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['error' => 'Invalid request method.']);
            exit;
        }

        $listId = $_POST['list_id'] ? (int)$_POST['list_id'] : null;
        $matchType = $_POST['match_type'] ?? 'all';
        
        $rules = [];
        if (!empty($_POST['rules']) && is_array($_POST['rules'])) {
            foreach ($_POST['rules'] as $rule) {
                if (!empty($rule['field_name'])) {
                    $rules[] = [
                        'field_name' => $rule['field_name'],
                        'operator' => $rule['operator'] ?? 'equals',
                        'value' => $rule['value'] ?? ''
                    ];
                }
            }
        }

        $contacts = $this->segmentModel->queryContacts($listId, $matchType, $rules);

        // Build HTML table for preview
        $html = '<table style="width:100%; border-collapse: collapse; font-size: 13px;">';
        $html .= '<thead><tr style="border-bottom: 2px solid #e2e8f0; text-align: left;"><th style="padding: 10px;">Name</th><th style="padding: 10px;">Email</th><th style="padding: 10px;">Location</th><th style="padding: 10px;">Company</th></tr></thead>';
        $html .= '<tbody>';

        if (empty($contacts)) {
            $html .= '<tr><td colspan="4" style="text-align: center; padding: 20px; color: #999;">No contacts match the current criteria.</td></tr>';
        } else {
            foreach ($contacts as $c) {
                $location = trim(($c['city'] ?? '') . ' ' . ($c['country'] ?? ''));
                $html .= '<tr style="border-bottom: 1px solid #edf2f7;">';
                $html .= '<td style="padding: 10px; font-weight: bold;">' . htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) . '</td>';
                $html .= '<td style="padding: 10px;">' . htmlspecialchars($c['email']) . '</td>';
                $html .= '<td style="padding: 10px; color: #666;">' . htmlspecialchars($location ? $location : '-') . '</td>';
                $html .= '<td style="padding: 10px; color: #666;">' . htmlspecialchars($c['company'] ? $c['company'] : '-') . '</td>';
                $html .= '</tr>';
            }
        }
        $html .= '</tbody></table>';

        echo json_encode([
            'count' => count($contacts),
            'html' => $html
        ]);
        exit;
    }
}
