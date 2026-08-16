<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Form;
use App\Models\ContactList;
use App\Models\CustomField;
use App\Models\Contact;

class FormsController extends Controller {

    public function index() {
        $formModel = new Form();
        $forms = $formModel->getAll();

        $this->render('forms/index', [
            'page_title' => 'Form Builder',
            'forms' => $forms
        ]);
    }

    public function create() {
        $listModel = new ContactList();
        $customFieldModel = new CustomField();

        $this->render('forms/create', [
            'page_title' => 'Create New Form',
            'lists' => $listModel->getAll(),
            'customFields' => $customFieldModel->getAll()
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formModel = new Form();
            
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'list_id' => $_POST['list_id'] ?? null,
                'theme_color' => $_POST['theme_color'] ?? '#1877f2',
                'button_text' => trim($_POST['button_text'] ?? 'Subscribe'),
                'success_message' => trim($_POST['success_message'] ?? 'Thank you for subscribing!'),
                'status' => 'active'
            ];

            // Build fields array based on selections
            // We always require email.
            $fields = [];
            $fields[] = ['field_name' => 'email', 'label_text' => 'Email Address', 'is_required' => 1];

            if (!empty($_POST['fields']) && is_array($_POST['fields'])) {
                foreach ($_POST['fields'] as $fieldName) {
                    if ($fieldName === 'email') continue;
                    $fields[] = [
                        'field_name' => $fieldName,
                        'label_text' => $_POST['labels'][$fieldName] ?? ucwords(str_replace('_', ' ', $fieldName)),
                        'is_required' => isset($_POST['required'][$fieldName]) ? 1 : 0
                    ];
                }
            }

            $formId = $formModel->createWithFields($data, $fields);
            
            if ($formId) {
                $_SESSION['flash_success'] = "Form created successfully.";
                $this->redirect('index.php?route=forms/embed&id=' . $formId);
            } else {
                $_SESSION['flash_error'] = "Error creating form.";
                $this->redirect('index.php?route=forms/create');
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? 0;
        $formModel = new Form();
        $form = $formModel->getWithFields($id);

        if (!$form) {
            $_SESSION['flash_error'] = "Form not found.";
            $this->redirect('index.php?route=forms');
        }

        $listModel = new ContactList();
        $customFieldModel = new CustomField();

        $this->render('forms/edit', [
            'page_title' => 'Edit Form',
            'form' => $form,
            'lists' => $listModel->getAll(),
            'customFields' => $customFieldModel->getAll()
        ]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? 0;
            $formModel = new Form();
            
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'list_id' => $_POST['list_id'] ?? null,
                'theme_color' => $_POST['theme_color'] ?? '#1877f2',
                'button_text' => trim($_POST['button_text'] ?? 'Subscribe'),
                'success_message' => trim($_POST['success_message'] ?? 'Thank you for subscribing!'),
                'status' => $_POST['status'] ?? 'active'
            ];

            $fields = [];
            $fields[] = ['field_name' => 'email', 'label_text' => $_POST['labels']['email'] ?? 'Email Address', 'is_required' => 1];

            if (!empty($_POST['fields']) && is_array($_POST['fields'])) {
                foreach ($_POST['fields'] as $fieldName) {
                    if ($fieldName === 'email') continue;
                    $fields[] = [
                        'field_name' => $fieldName,
                        'label_text' => $_POST['labels'][$fieldName] ?? ucwords(str_replace('_', ' ', $fieldName)),
                        'is_required' => isset($_POST['required'][$fieldName]) ? 1 : 0
                    ];
                }
            }

            if ($formModel->updateWithFields($id, $data, $fields)) {
                $_SESSION['flash_success'] = "Form updated successfully.";
            } else {
                $_SESSION['flash_error'] = "Error updating form.";
            }
            $this->redirect('index.php?route=forms');
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? 0;
        $formModel = new Form();
        if ($formModel->delete($id)) {
            $_SESSION['flash_success'] = "Form deleted successfully.";
        }
        $this->redirect('index.php?route=forms');
    }

    public function embed() {
        $id = $_GET['id'] ?? 0;
        $formModel = new Form();
        $form = $formModel->getWithFields($id);

        if (!$form) {
            $this->redirect('index.php?route=forms');
        }

        $appUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
        $basePath = dirname($_SERVER['PHP_SELF']);
        if ($basePath == '/' || $basePath == '\\') $basePath = '';
        $fullUrl = $appUrl . $basePath;

        $this->render('forms/embed', [
            'page_title' => 'Embed Form',
            'form' => $form,
            'appUrl' => $fullUrl
        ]);
    }

    // Lead Capture Endpoint (Accepts POST, handles CORS)
    public function capture() {
        // Enable CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        // Handle preflight OPTIONS request
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            exit;
        }

        $formId = $_GET['form'] ?? ($_POST['form_id'] ?? 0);
        $formModel = new Form();
        $form = $formModel->getWithFields($formId);

        if (!$form || $form['status'] !== 'active') {
            http_response_code(404);
            echo json_encode(['error' => 'Form not found or inactive.']);
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Valid email is required.']);
            exit;
        }

        $contactModel = new Contact();
        $coreFieldsList = ['first_name', 'last_name', 'phone', 'company', 'job_title', 'country', 'city'];
        
        $coreData = ['email' => $email];
        $customData = [];

        foreach ($form['fields'] as $field) {
            $name = $field['field_name'];
            if ($name === 'email') continue;
            
            $value = trim($_POST[$name] ?? '');
            if ($field['is_required'] && $value === '') {
                http_response_code(400);
                echo json_encode(['error' => "{$field['label_text']} is required."]);
                exit;
            }

            if (in_array($name, $coreFieldsList)) {
                $coreData[$name] = $value;
            } else {
                $customData[$name] = $value;
            }
        }

        $existing = $contactModel->findByEmail($email);
        $contactId = null;

        if ($existing) {
            $contactId = $existing['id'];
            $contactModel->update($contactId, $coreData);
        } else {
            $coreData['status'] = 'active';
            $coreData['unsubscribe_token'] = bin2hex(random_bytes(16));
            $contactId = $contactModel->create($coreData);
        }

        if ($contactId && !empty($customData)) {
            $contactModel->saveCustomFields($contactId, $customData);
        }

        if ($contactId && !empty($form['list_id'])) {
            $listModel = new ContactList();
            try {
                $listModel->addContact($form['list_id'], $contactId);
            } catch (\Exception $e) { }
        }

        if ($contactId) {
            try {
                $automationModel = new \App\Models\Automation();
                $automationModel->trigger('form_submit', $formId, $contactId);
            } catch (\Exception $e) { }
        }

        // Check if AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' || isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => $form['success_message']]);
            exit;
        }

        // Standard HTML submit redirect
        $appUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['PHP_SELF']);
        header("Location: $appUrl/index.php?route=forms/success&msg=" . urlencode($form['success_message']));
        exit;
    }

    public function success() {
        $msg = $_GET['msg'] ?? 'Thank you for subscribing!';
        echo "<!DOCTYPE html><html><head><title>Success</title><meta name='viewport' content='width=device-width, initial-scale=1'><style>body{font-family:-apple-system,system-ui,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;background:#f8f9fa;margin:0;} .box{background:#fff;padding:40px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);text-align:center;} h2{color:#28a745;margin-bottom:10px;}</style></head><body>";
        echo "<div class='box'><h2>Success!</h2><p>" . htmlspecialchars($msg) . "</p></div>";
        echo "</body></html>";
        exit;
    }

    public function serveScript() {
        $id = $_GET['id'] ?? 0;
        $appUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['PHP_SELF']);
        
        $formModel = new Form();
        $form = $formModel->getWithFields($id);
        
        if (!$form || $form['status'] !== 'active') {
            header("Content-Type: application/javascript");
            echo "console.error('Email App: Form not found or inactive.');";
            exit;
        }

        // Generate HTML string for the form
        $html = "<div class='email-mkg-form-container' style='max-width:400px;margin:0 auto;font-family:sans-serif;'>";
        $html .= "<form id='email-mkg-form-{$id}' action='{$appUrl}/index.php?route=forms/capture&form={$id}' method='POST' style='display:flex;flex-direction:column;gap:15px;'>";
        $html .= "<input type='hidden' name='ajax' value='1'>";

        foreach ($form['fields'] as $field) {
            $req = $field['is_required'] ? "required" : "";
            $html .= "<div style='display:flex;flex-direction:column;gap:5px;'>";
            $html .= "<label style='font-weight:bold;font-size:14px;color:#333;'>" . htmlspecialchars($field['label_text']) . ($field['is_required'] ? " *" : "") . "</label>";
            $type = ($field['field_name'] === 'email') ? 'email' : 'text'; // Handle date/boolean types if needed
            $html .= "<input type='{$type}' name='{$field['field_name']}' {$req} style='padding:10px;border:1px solid #ccc;border-radius:4px;font-size:14px;'>";
            $html .= "</div>";
        }

        $html .= "<button type='submit' style='background:{$form['theme_color']};color:#fff;padding:12px;border:none;border-radius:4px;font-size:16px;font-weight:bold;cursor:pointer;transition:opacity 0.2s;'>" . htmlspecialchars($form['button_text']) . "</button>";
        $html .= "<div id='email-mkg-msg-{$id}' style='display:none;padding:10px;border-radius:4px;font-size:14px;text-align:center;'></div>";
        $html .= "</form></div>";

        // Generate the JS to inject it
        header("Content-Type: application/javascript");
        
        $js = "
(function() {
    var containerId = 'email-mkg-embed-{$id}';
    var scriptTags = document.getElementsByTagName('script');
    var currentScript = scriptTags[scriptTags.length - 1];
    
    // Inject HTML
    var wrapper = document.createElement('div');
    wrapper.id = containerId;
    wrapper.innerHTML = " . json_encode($html) . ";
    currentScript.parentNode.insertBefore(wrapper, currentScript);

    // Attach AJAX event listener
    var form = document.getElementById('email-mkg-form-{$id}');
    var msgDiv = document.getElementById('email-mkg-msg-{$id}');

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(form);
        var btn = form.querySelector('button');
        var originalBtnText = btn.innerText;
        btn.innerText = 'Submitting...';
        btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            btn.innerText = originalBtnText;
            btn.disabled = false;
            msgDiv.style.display = 'block';
            if(data.success) {
                msgDiv.style.background = '#d4edda';
                msgDiv.style.color = '#155724';
                msgDiv.innerText = data.message;
                form.reset();
            } else {
                msgDiv.style.background = '#f8d7da';
                msgDiv.style.color = '#721c24';
                msgDiv.innerText = data.error || 'An error occurred.';
            }
        })
        .catch(error => {
            btn.innerText = originalBtnText;
            btn.disabled = false;
            msgDiv.style.display = 'block';
            msgDiv.style.background = '#f8d7da';
            msgDiv.style.color = '#721c24';
            msgDiv.innerText = 'A network error occurred.';
        });
    });
})();
        ";
        echo trim($js);
        exit;
    }
}
