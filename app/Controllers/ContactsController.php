<?php
/**
 * Contacts Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;

class ContactsController extends Controller {
    protected $contactModel;
    protected $db;

    public function __construct() {
        $this->contactModel = new Contact();
        $this->db = \App\Core\Database::getInstance()->getConnection();
    }

    public function index() {
        $tagModel = new \App\Models\Tag();
        $contacts = $this->contactModel->getAll();
        
        // Attach tags and custom fields to each contact
        foreach ($contacts as &$contact) {
            $contact['tags'] = $tagModel->getForContact($contact['id']);
            $contact['custom_fields'] = $this->contactModel->getCustomFields($contact['id']);
        }
        
        $this->render('contacts/index', [
            'page_title' => 'Contacts List',
            'contacts' => $contacts
        ]);
    }

    public function create() {
        $tagModel = new \App\Models\Tag();
        $listModel = new \App\Models\ContactList();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'email' => $_POST['email'] ?? '',
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'company' => $_POST['company'] ?? '',
                'job_title' => $_POST['job_title'] ?? '',
                'country' => $_POST['country'] ?? '',
                'city' => $_POST['city'] ?? '',
                'status' => $_POST['status'] ?? 'active',
                'unsubscribe_token' => bin2hex(random_bytes(16))
            ];
            
            if (!empty($data['email'])) {
                $contactId = $this->contactModel->create($data);
                
                // Handle Tags
                $tags = $_POST['tags'] ?? [];
                foreach ($tags as $tagId) {
                    $tagModel->attachToContact($contactId, $tagId);
                }

                // Handle Lists
                $lists = $_POST['lists'] ?? [];
                foreach ($lists as $listId) {
                    $listModel->addContact($listId, $contactId);
                }
                
                // Handle Custom Fields
                if (!empty($_POST['custom_fields'])) {
                    $this->contactModel->saveCustomFields($contactId, $_POST['custom_fields']);
                }
                
                $this->redirect('index.php?route=contacts');
            }
        }
        
        $tags = $tagModel->getAll();
        $lists = $listModel->getAll();
        
        $customFieldModel = new \App\Models\CustomField();
        $customFields = $customFieldModel->getAll();

        $countries = \App\Helpers\Countries::getList();

        $this->render('contacts/create', [
            'page_title' => 'Add Contact',
            'tags' => $tags,
            'lists' => $lists,
            'customFields' => $customFields,
            'countries' => $countries
        ]);
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=contacts');

        $tagModel = new \App\Models\Tag();
        $listModel = new \App\Models\ContactList();
        $contact = $this->contactModel->find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'email' => $_POST['email'] ?? '',
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'company' => $_POST['company'] ?? '',
                'job_title' => $_POST['job_title'] ?? '',
                'country' => $_POST['country'] ?? '',
                'city' => $_POST['city'] ?? '',
                'status' => $_POST['status'] ?? 'active'
            ];

            $this->contactModel->update($id, $data);

            // Sync Tags (Simple overwrite for now)
            $this->db->prepare("DELETE FROM contact_tags WHERE contact_id = ?")->execute([$id]);
            foreach ($_POST['tags'] ?? [] as $tagId) {
                $tagModel->attachToContact($id, $tagId);
            }

            // Sync Lists
            $this->db->prepare("DELETE FROM list_contacts WHERE contact_id = ?")->execute([$id]);
            foreach ($_POST['lists'] ?? [] as $listId) {
                $listModel->addContact($listId, $id);
            }

            // Save Custom Fields
            if (isset($_POST['custom_fields'])) {
                $this->contactModel->saveCustomFields($id, $_POST['custom_fields']);
            }

            $this->redirect('index.php?route=contacts');
        }

        $customFieldModel = new \App\Models\CustomField();
        $customFieldsDef = $customFieldModel->getAll();
        $contactCustomValues = $this->contactModel->getCustomFields($id);

        $countries = \App\Helpers\Countries::getList();

        $this->render('contacts/edit', [
            'page_title' => 'Edit Contact',
            'contact' => $contact,
            'tags' => $tagModel->getAll(),
            'lists' => $listModel->getAll(),
            'contact_tags' => array_column($tagModel->getForContact($id), 'id'),
            'contact_lists' => array_column($this->db->query("SELECT list_id FROM list_contacts WHERE contact_id = $id")->fetchAll(), 'list_id'),
            'customFieldsDef' => $customFieldsDef,
            'contactCustomValues' => $contactCustomValues,
            'countries' => $countries
        ]);
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->contactModel->delete($id);
            $_SESSION['flash_success'] = "Contact deleted successfully!";
        }
        $this->redirect('index.php?route=contacts');
    }

    public function export() {
        $contacts = $this->contactModel->getAll();
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=contacts_export_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Email', 'First Name', 'Last Name', 'Status', 'Date Joined']);
        
        foreach ($contacts as $c) {
            fputcsv($output, [
                $c['email'], 
                $c['first_name'], 
                $c['last_name'], 
                $c['status'], 
                $c['created_at']
            ]);
        }
        fclose($output);
        exit;
    }
}
