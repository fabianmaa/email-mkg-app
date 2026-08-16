<?php
/**
 * CustomFields Controller
 */

namespace App\Controllers;

use App\Models\CustomField;

class CustomFieldsController {
    private $fieldModel;

    public function __construct() {
        $this->fieldModel = new CustomField();
    }

    public function index() {
        $fields = $this->fieldModel->getAll();
        require ROOT_PATH . '/views/custom_fields/index.php';
    }

    public function create() {
        require ROOT_PATH . '/views/custom_fields/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Very simple snake_case generation for the internal name
            $name = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $_POST['label'])));
            $label = trim($_POST['label']);
            $type = $_POST['type'] ?? 'text';

            if (empty($label)) {
                $_SESSION['flash_error'] = "Label is required.";
                header("Location: index.php?route=customFields/create");
                exit;
            }

            try {
                $this->fieldModel->create([
                    'name' => $name,
                    'label' => $label,
                    'type' => $type
                ]);
                $_SESSION['flash_success'] = "Custom field created successfully.";
                header("Location: index.php?route=customFields");
            } catch (\Exception $e) {
                $_SESSION['flash_error'] = "Error creating field. The name might already exist.";
                header("Location: index.php?route=customFields/create");
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?route=customFields");
            exit;
        }

        $field = $this->fieldModel->find($id);
        if (!$field) {
            header("Location: index.php?route=customFields");
            exit;
        }

        require ROOT_PATH . '/views/custom_fields/edit.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $label = trim($_POST['label']);
            $type = $_POST['type'] ?? 'text';

            if (empty($label)) {
                $_SESSION['flash_error'] = "Label is required.";
                header("Location: index.php?route=customFields/edit&id=" . $id);
                exit;
            }

            try {
                $this->fieldModel->update($id, [
                    'label' => $label,
                    'type' => $type
                ]);
                $_SESSION['flash_success'] = "Custom field updated successfully.";
                header("Location: index.php?route=customFields");
            } catch (\Exception $e) {
                $_SESSION['flash_error'] = "Error updating field.";
                header("Location: index.php?route=customFields/edit&id=" . $id);
            }
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            try {
                $this->fieldModel->delete($id);
                $_SESSION['flash_success'] = "Custom field deleted.";
            } catch (\Exception $e) {
                $_SESSION['flash_error'] = "Cannot delete this field.";
            }
        }
        header("Location: index.php?route=customFields");
    }
}
