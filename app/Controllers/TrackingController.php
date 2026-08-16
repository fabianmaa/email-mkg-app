<?php
/**
 * Public Tracking Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\CampaignLog;

class TrackingController extends Controller {
    /**
     * Track Email Open (Pixel)
     */
    public function open() {
        $logId = $_GET['log_id'] ?? null;
        if ($logId) {
            $logModel = new CampaignLog();
            $logModel->logOpen($logId);
        }

        // Return 1x1 transparent GIF
        header('Content-Type: image/gif');
        echo base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        exit;
    }

    /**
     * Track Link Click
     */
    public function click() {
        $logId = $_GET['log_id'] ?? null;
        $url = $_GET['url'] ?? '';

        if ($logId) {
            $logModel = new CampaignLog();
            $logModel->logClick($logId, $url);
        }

        if (empty($url)) {
            $url = 'index.php'; // Fallback
        }

        header("Location: " . $url);
        exit;
    }
}
