<?php
/**
 * Settings Controller (SMTP Management)
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Smtp;
use App\Services\Mailer;

class SettingsController extends Controller {
    protected $smtpModel;

    public function __construct() {
        $this->smtpModel = new Smtp();
    }

    public function index() {
        $settings = $this->smtpModel->getAll();
        $this->render('settings/index', [
            'page_title' => 'SMTP Settings',
            'smtp_settings' => $settings
        ]);
    }

    public function smtp_create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'name' => $_POST['name'] ?? 'Main SMTP',
                    'host' => $_POST['host'] ?? '',
                    'port' => (int)($_POST['port'] ?? 587),
                    'username' => $_POST['username'] ?? '',
                    'password' => $_POST['password'] ?? '',
                    'encryption' => $_POST['encryption'] ?? 'tls',
                    'from_email' => $_POST['from_email'] ?? '',
                    'from_name' => $_POST['from_name'] ?? 'Email App',
                    'is_default' => 1
                ];

                if (!empty($data['host']) && !empty($data['from_email'])) {
                    $this->smtpModel->create($data);
                    $_SESSION['flash_success'] = "SMTP configuration saved successfully!";
                    $this->redirect('index.php?route=settings');
                } else {
                    $_SESSION['flash_error'] = "Host and From Email are required.";
                }
            } catch (\Exception $e) {
                $_SESSION['flash_error'] = "Database Error: " . $e->getMessage();
            }
        }
        $this->render('settings/create', ['page_title' => 'Configure SMTP']);
    }

    public function smtp_edit() {
        $id = $_GET['id'] ?? 0;
        $server = $this->smtpModel->find($id);
        if (!$server) $this->redirect('index.php?route=settings');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'name' => $_POST['name'] ?? '',
                    'host' => $_POST['host'] ?? '',
                    'port' => (int)($_POST['port'] ?? 587),
                    'username' => $_POST['username'] ?? '',
                    'password' => $_POST['password'] ?? '',
                    'encryption' => $_POST['encryption'] ?? 'tls',
                    'from_email' => $_POST['from_email'] ?? '',
                    'from_name' => $_POST['from_name'] ?? '',
                    'is_default' => isset($_POST['is_default']) ? 1 : 0
                ];

                $this->smtpModel->update($id, $data);
                $_SESSION['flash_success'] = "SMTP configuration updated successfully!";
                $this->redirect('index.php?route=settings');
            } catch (\Exception $e) {
                $_SESSION['flash_error'] = "Error updating database: " . $e->getMessage();
            }
        }

        $this->render('settings/edit', [
            'page_title' => 'Edit SMTP Settings',
            'server' => $server
        ]);
    }

    public function smtp_delete() {
        $id = $_GET['id'] ?? 0;
        if ($id) {
            $this->smtpModel->delete($id);
            $_SESSION['flash_success'] = "Server deleted.";
        }
        $this->redirect('index.php?route=settings');
    }

    public function test_email() {
        $email = $_POST['test_email'] ?? '';
        if (empty($email)) {
            $this->redirect('index.php?route=settings');
        }

        try {
            $mailer = new Mailer();
            $mailer->send($email, "Test Email from Email Marketing App", "This is a test email to verify your SMTP configuration.");
            $_SESSION['flash_success'] = "Test email sent successfully to $email!";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = "Failed to send email: " . $e->getMessage();
        }

        $this->redirect('index.php?route=settings');
    }

    public function seedDemoData() {
        require_once ROOT_PATH . '/seed_premium_data.php';
        try {
            if (seedPremiumDemoData()) {
                $_SESSION['flash_success'] = "¡Plantillas y Automatizaciones Premium de demostración cargadas correctamente!";
            } else {
                $_SESSION['flash_error'] = "Hubo un problema cargando los datos de demostración.";
            }
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = "Error al ejecutar el cargador: " . $e->getMessage();
        }
        $this->redirect('index.php?route=settings');
    }
}
