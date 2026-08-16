<?php
/**
 * Public Subscription Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\ContactList;

class SubscribeController extends Controller {
    public function index() {
        $listId = $_GET['list'] ?? 0;
        if (!$listId) die("Invalid list.");

        $listModel = new ContactList();
        $list = $listModel->find($listId);

        $this->render('subscribe/form', [
            'page_title' => 'Join our List: ' . $list['name'],
            'list' => $list,
            'layout' => false
        ]);
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $listId = $_POST['list_id'] ?? 0;
            $email = trim($_POST['email'] ?? '');
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');

            if (empty($email) || !$listId) {
                die("Email and list are required.");
            }

            $contactModel = new Contact();
            $listModel = new ContactList();

            // Check if exists
            $contact = $contactModel->findByEmail($email);
            $token = bin2hex(random_bytes(16));
            
            if ($contact) {
                $contactId = $contact['id'];
                // If they are already active, we don't need to do double opt-in again
                if ($contact['status'] === 'active') {
                    $this->redirect('index.php?route=subscribe/success&list_id=' . $listId . '&status=already_subscribed');
                }
            } else {
                $contactId = $contactModel->create([
                    'email' => $email,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'status' => 'pending',
                    'verification_token' => $token,
                    'unsubscribe_token' => bin2hex(random_bytes(16))
                ]);
            }

            // Add to list
            try { $listModel->addContact($listId, $contactId); } catch (\Exception $e) {}

            // Send Verification Email
            $mailer = new \App\Services\Mailer();
            $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . explode('?', $_SERVER['REQUEST_URI'])[0];
            $verifyUrl = $baseUrl . '?route=subscribe/verify&token=' . $token . '&email=' . urlencode($email);
            
            $subject = "Confirm your subscription";
            $body = "<h2>Hello " . htmlspecialchars($firstName) . "!</h2>" .
                    "<p>Please confirm your subscription to our list by clicking the button below:</p>" .
                    "<p><a href='$verifyUrl' style='background: #1877f2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Confirm Subscription</a></p>" .
                    "<p>If you didn't request this, you can ignore this email.</p>";
            
            try {
                $mailer->send($email, $subject, $body);
            } catch (\Exception $e) {
                // Log error but don't stop user? In production we should handle this.
            }

            $this->render('subscribe/pending', [
                'page_title' => 'Almost ready!',
                'email' => $email,
                'layout' => false
            ]);
        }
    }

    public function verify() {
        $token = $_GET['token'] ?? '';
        $email = $_GET['email'] ?? '';
        
        if ($token && $email) {
            $contactModel = new Contact();
            $contact = $contactModel->findByEmail($email);
            
            if ($contact && $contact['verification_token'] === $token) {
                $contactModel->update($contact['id'], [
                    'status' => 'active',
                    'verification_token' => null
                ]);
                
                // Trigger Automations for any list they joined while pending
                try {
                    $db = \App\Core\Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT list_id FROM list_contacts WHERE contact_id = ?");
                    $stmt->execute([$contact['id']]);
                    $lists = $stmt->fetchAll();
                    $automationModel = new \App\Models\Automation();
                    foreach ($lists as $list) {
                        $automationModel->trigger('list_join', $list['list_id'], $contact['id']);
                    }
                } catch (\Exception $e) {}
                
                $this->render('subscribe/success', [
                    'page_title' => 'Success!',
                    'message' => 'Your subscription has been confirmed.',
                    'layout' => false
                ]);
                return;
            }
        }
        die("Invalid or expired verification link.");
    }
}
