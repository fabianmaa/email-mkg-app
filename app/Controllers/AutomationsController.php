<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Automation;
use App\Models\ContactList;
use App\Models\Form;
use App\Models\Tag;
use App\Models\Template;

class AutomationsController extends Controller {
    protected $automationModel;

    public function __construct() {
        $this->automationModel = new Automation();
    }

    public function index() {
        $automations = $this->automationModel->getAll();

        // Count enqueued items for each automation
        $db = \App\Core\Database::getInstance()->getConnection();
        foreach ($automations as &$a) {
            $stmt = $db->prepare("SELECT COUNT(*) FROM automation_queue WHERE automation_id = ? AND status = 'sent'");
            $stmt->execute([$a['id']]);
            $a['sent_count'] = $stmt->fetchColumn();

            $stmt2 = $db->prepare("SELECT COUNT(*) FROM automation_queue WHERE automation_id = ? AND status = 'pending'");
            $stmt2->execute([$a['id']]);
            $a['pending_count'] = $stmt2->fetchColumn();
        }

        $this->render('automations/index', [
            'page_title' => 'Marketing Automations',
            'automations' => $automations
        ]);
    }

    public function create() {
        $listModel = new ContactList();
        $formModel = new Form();
        $tagModel = new Tag();
        $templateModel = new Template();

        $this->render('automations/create', [
            'page_title' => 'Create Automation',
            'lists' => $listModel->getAll(),
            'forms' => $formModel->getAll(),
            'tags' => $tagModel->getAll(),
            'templates' => $templateModel->getAll()
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $triggerType = $_POST['trigger_type'] ?? '';
            $triggerValue = '';

            if ($triggerType === 'list_join') {
                $triggerValue = $_POST['trigger_list_id'] ?? '';
            } elseif ($triggerType === 'form_submit') {
                $triggerValue = $_POST['trigger_form_id'] ?? '';
            } elseif ($triggerType === 'tag_added') {
                $triggerValue = $_POST['trigger_tag_id'] ?? '';
            }

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'trigger_type' => $triggerType,
                'trigger_value' => $triggerValue,
                'status' => $_POST['status'] ?? 'active'
            ];

            $steps = $_POST['steps'] ?? [];

            if (empty($data['name']) || empty($data['trigger_type']) || empty($data['trigger_value']) || empty($steps)) {
                $_SESSION['flash_error'] = "All fields and at least one step are required.";
                $this->redirect('index.php?route=automations/create');
            }

            $newId = $this->automationModel->create($data);
            if ($newId) {
                $this->automationModel->syncSteps($newId, $steps);
                $_SESSION['flash_success'] = "Automation sequence created successfully.";
                $this->redirect('index.php?route=automations');
            } else {
                $_SESSION['flash_error'] = "Error saving automation.";
                $this->redirect('index.php?route=automations/create');
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=automations');

        $automation = $this->automationModel->find($id);
        if (!$automation) {
            $_SESSION['flash_error'] = "Automation not found.";
            $this->redirect('index.php?route=automations');
        }

        $listModel = new ContactList();
        $formModel = new Form();
        $tagModel = new Tag();
        $templateModel = new Template();

        $steps = $this->automationModel->getSteps($id);

        $this->render('automations/edit', [
            'page_title' => 'Edit Automation',
            'automation' => $automation,
            'steps' => $steps,
            'lists' => $listModel->getAll(),
            'forms' => $formModel->getAll(),
            'tags' => $tagModel->getAll(),
            'templates' => $templateModel->getAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if (!$id) $this->redirect('index.php?route=automations');

            $triggerType = $_POST['trigger_type'] ?? '';
            $triggerValue = '';

            if ($triggerType === 'list_join') {
                $triggerValue = $_POST['trigger_list_id'] ?? '';
            } elseif ($triggerType === 'form_submit') {
                $triggerValue = $_POST['trigger_form_id'] ?? '';
            } elseif ($triggerType === 'tag_added') {
                $triggerValue = $_POST['trigger_tag_id'] ?? '';
            }

            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'trigger_type' => $triggerType,
                'trigger_value' => $triggerValue,
                'status' => $_POST['status'] ?? 'active'
            ];

            $steps = $_POST['steps'] ?? [];

            if (empty($data['name']) || empty($data['trigger_type']) || empty($data['trigger_value']) || empty($steps)) {
                $_SESSION['flash_error'] = "All fields and at least one step are required.";
                $this->redirect('index.php?route=automations/edit&id=' . $id);
            }

            if ($this->automationModel->update($id, $data)) {
                $this->automationModel->syncSteps($id, $steps);
                $_SESSION['flash_success'] = "Automation sequence updated successfully.";
            } else {
                $_SESSION['flash_error'] = "Error updating automation.";
            }
            $this->redirect('index.php?route=automations');
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->automationModel->delete($id);
            $_SESSION['flash_success'] = "Automation deleted successfully.";
        }
        $this->redirect('index.php?route=automations');
    }
}
