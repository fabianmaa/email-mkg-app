<?php
/**
 * Auth Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['admin_id'])) {
            $this->redirect('index.php?route=dashboard');
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = "Please enter both username and password.";
            } else {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_user'] = $user['username'];
                    $this->redirect('index.php?route=dashboard');
                } else {
                    $error = "Invalid username or password.";
                }
            }
        }

        $this->render('auth/login', [
            'error' => $error, 
            'page_title' => 'Login',
            'layout' => false
        ]);
    }

    public function logout() {
        session_destroy();
        $this->redirect('index.php?route=auth/login');
    }
}
