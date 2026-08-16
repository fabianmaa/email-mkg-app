<?php
/**
 * Base Controller
 */

namespace App\Core;

class Controller {
    protected function render($view, $data = []) {
        extract($data);
        $viewFile = VIEW_PATH . '/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            // Check if we should use a layout (default: true)
            $useLayout = isset($data['layout']) ? $data['layout'] : true;
            
            if ($useLayout) {
                require VIEW_PATH . '/layout/header.php';
                require $viewFile;
                require VIEW_PATH . '/layout/footer.php';
            } else {
                require $viewFile;
            }
        } else {
            die("View $view not found.");
        }
    }

    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    protected function redirect($path) {
        header("Location: " . $path);
        exit;
    }
}
