<?php
/**
 * Templates Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Template;

class TemplatesController extends Controller {
    protected $templateModel;

    public function __construct() {
        $this->templateModel = new Template();
    }

    public function index() {
        $templates = $this->templateModel->getAll();
        $this->render('templates/index', [
            'page_title' => 'Email Templates',
            'templates' => $templates
        ]);
    }

    public function choose() {
        $this->render('templates/choose', ['page_title' => 'Choose Template']);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'subject' => $_POST['subject'] ?? '',
                'content_html' => $_POST['content_html'] ?? ''
            ];
            if (!empty($data['name'])) {
                $this->templateModel->create($data);
                $this->redirect('index.php?route=templates');
            }
        }
        $this->render('templates/create', [
            'page_title' => 'Create Template',
            'preset' => $_GET['preset'] ?? ''
        ]);
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=templates');

        $template = $this->templateModel->find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'subject' => $_POST['subject'] ?? '',
                'content_html' => $_POST['content_html'] ?? ''
            ];
            $this->templateModel->update($id, $data);
            $this->redirect('index.php?route=templates');
        }

        $this->render('templates/edit', [
            'page_title' => 'Edit Template',
            'template' => $template
        ]);
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->templateModel->delete($id);
        }
        $this->redirect('index.php?route=templates');
    }
}
