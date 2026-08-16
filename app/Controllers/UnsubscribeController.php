<?php
/**
 * Public Unsubscribe Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;

class UnsubscribeController extends Controller {
    public function index() {
        $email = $_GET['email'] ?? '';
        $token = $_GET['token'] ?? '';
        $log_id = $_GET['log_id'] ?? null;
        
        if (!$email || !$token) {
            die("Invalid unsubscribe request.");
        }

        $contactModel = new Contact();
        $contact = $contactModel->findByEmail($email);

        if ($contact && $contact['unsubscribe_token'] === $token) {
            $this->render('unsubscribe/confirm', [
                'page_title' => 'Confirm Unsubscribe',
                'email' => $email,
                'token' => $token,
                'log_id' => $log_id,
                'layout' => false
            ]);
            return;
        }

        die("Invalid or expired unsubscribe link.");
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Invalid method.");
        }

        $email = $_POST['email'] ?? '';
        $token = $_POST['token'] ?? '';
        $log_id = $_POST['log_id'] ?? null;

        $contactModel = new Contact();
        $contact = $contactModel->findByEmail($email);

        if ($contact && $contact['unsubscribe_token'] === $token) {
            $contactModel->update($contact['id'], [
                'status' => 'unsubscribed',
                'unsubscribed_at' => date('Y-m-d H:i:s')
            ]);

            $db = \App\Core\Database::getInstance()->getConnection();

            if ($log_id) {
                $stmt = $db->prepare("UPDATE campaign_logs SET status = 'unsubscribed' WHERE id = ?");
                $stmt->execute([$log_id]);
            }

            // Obtener la última lista en la que estuvo para el botón de resubscribirse
            $stmt = $db->prepare("SELECT list_id FROM list_contacts WHERE contact_id = ? ORDER BY list_id DESC LIMIT 1");
            $stmt->execute([$contact['id']]);
            $list_id = $stmt->fetchColumn() ?: 0;

            $this->render('unsubscribe/success', [
                'page_title' => 'Unsubscribed',
                'email' => $email,
                'list_id' => $list_id,
                'layout' => false
            ]);
            return;
        }

        die("Invalid or expired unsubscribe link.");
    }
}
