<?php
/**
 * Lists Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactList;
use App\Models\Contact;

class ListsController extends Controller {
    protected $listModel;

    public function __construct() {
        $this->listModel = new ContactList();
    }

    public function index() {
        $lists = $this->listModel->getAll();
        $this->render('lists/index', [
            'page_title' => 'Email Lists',
            'lists' => $lists
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'description' => $_POST['description'] ?? ''
            ];
            if (!empty($data['name'])) {
                $this->listModel->create($data);
                $this->redirect('index.php?route=lists');
            }
        }
        $this->render('lists/create', ['page_title' => 'Create List']);
    }

    public function view() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=lists');

        $list = $this->listModel->find($id);
        $contacts = $this->listModel->getContacts($id, 'active');
        $unsubscribed = $this->listModel->getContacts($id, 'unsubscribed');
        $not_in_list = $this->listModel->getNonContacts($id);
        
        $this->render('lists/view', [
            'page_title' => $list['name'],
            'list' => $list,
            'members' => $contacts,
            'unsubscribed' => $unsubscribed,
            'not_in_list' => $not_in_list
        ]);
    }

    public function add_members() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $listId = $_POST['list_id'] ?? 0;
            $contacts = $_POST['contacts'] ?? [];
            foreach ($contacts as $contactId) {
                $this->listModel->addContact($listId, $contactId);
            }
            $this->redirect('index.php?route=lists/view&id=' . $listId);
        }
    }

    public function remove_member() {
        $listId = $_GET['list_id'] ?? null;
        $contactId = $_GET['contact_id'] ?? null;
        if ($listId && $contactId) {
            $this->listModel->removeContact($listId, $contactId);
        }
        $this->redirect('index.php?route=lists/view&id=' . $listId);
    }
}
