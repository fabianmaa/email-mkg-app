<?php
/**
 * Dashboard Controller
 */

namespace App\Controllers;

use App\Core\Controller;

class DashboardController extends Controller {
    public function index() {
        $contactModel = new \App\Models\Contact();
        $campaignModel = new \App\Models\Campaign();
        
        $db = \App\Core\Database::getInstance()->getConnection();
        
        $data = [
            'page_title' => 'Dashboard Overview',
            'contacts_count' => $contactModel->countAll(),
            'campaigns_count' => count($campaignModel->getAll()),
            'recent_activity' => array_merge(
                $db->query("SELECT 'contact' as type, first_name as name, created_at FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll(),
                $db->query("SELECT 'campaign' as type, name, created_at FROM campaigns ORDER BY created_at DESC LIMIT 5")->fetchAll()
            )
        ];
        
        // Sort activity by date
        usort($data['recent_activity'], function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        $this->render('dashboard/index', $data);
    }
}
