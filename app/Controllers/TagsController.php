<?php
/**
 * Tags Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Tag;

class TagsController extends Controller {
    protected $tagModel;

    public function __construct() {
        $this->tagModel = new Tag();
    }

    public function index() {
        $tags = $this->tagModel->getAll();
        $this->render('tags/index', [
            'page_title' => 'Manage Tags',
            'tags' => $tags
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            if (!empty($name)) {
                $this->tagModel->create($name);
            }
        }
        $this->redirect('index.php?route=tags');
    }
}
