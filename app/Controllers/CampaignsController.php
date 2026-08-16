<?php
/**
 * Campaigns Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Campaign;
use App\Models\Template;
use App\Models\ContactList;
use App\Services\Mailer;

class CampaignsController extends Controller {
    protected $campaignModel;
    protected $contactModel;

    public function __construct() {
        $this->campaignModel = new Campaign();
        $this->contactModel = new \App\Models\Contact();
    }

    public function index() {
        $campaigns = $this->campaignModel->getAll();
        $queueModel = new \App\Models\Queue();
        
        // Enrich campaigns with stats and queue progress
        foreach ($campaigns as &$c) {
            $c['stats'] = $this->campaignModel->getStats($c['id']);
            if (in_array($c['status'], ['queued', 'sending'])) {
                $c['queue_progress'] = $queueModel->getProgress($c['id']);
            }
        }

        $this->render('campaigns/index', [
            'page_title' => 'Email Campaigns',
            'campaigns' => $campaigns
        ]);
    }

    public function create() {
        $templateModel = new Template();
        $listModel = new ContactList();
        $segmentModel = new \App\Models\Segment();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'template_id' => $_POST['template_id'] ?? 0,
                'list_id' => $_POST['list_id'] ?? 0,
                'segment_id' => $_POST['segment_id'] ? (int)$_POST['segment_id'] : null
            ];
            
            if (!empty($data['name']) && $data['template_id'] > 0 && $data['list_id'] > 0) {
                $this->campaignModel->create($data);
                $this->redirect('index.php?route=campaigns');
            }
        }

        $this->render('campaigns/create', [
            'page_title' => 'New Campaign',
            'templates' => $templateModel->getAll(),
            'lists' => $listModel->getAll(),
            'segments' => $segmentModel->getAll()
        ]);
    }

    public function send() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=campaigns');

        $campaign = $this->campaignModel->find($id);
        if (in_array($campaign['status'], ['queued', 'sending', 'sent'])) {
            $this->redirect('index.php?route=campaigns');
        }

        $listModel = new ContactList();
        $queueModel = new \App\Models\Queue();

        if (!empty($campaign['segment_id'])) {
            $segmentModel = new \App\Models\Segment();
            $contacts = $segmentModel->getContacts($campaign['segment_id']);
        } else {
            $contacts = $listModel->getContacts($campaign['list_id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $scheduled_for = !empty($_POST['scheduled_for']) ? date('Y-m-d H:i:s', strtotime($_POST['scheduled_for'])) : null;

            // 1. Mark Campaign as Queued with optional schedule
            $this->campaignModel->updateStatus($id, 'queued', $scheduled_for);
            
            // 2. Filter contacts (active only)
            $emailableContacts = array_filter($contacts, function($contact) {
                return $this->contactModel->isEmailable($contact['id']);
            });

            // 3. Bulk Add to Queue
            if (!empty($emailableContacts)) {
                $queueModel->bulkAdd($id, $emailableContacts);
                $_SESSION['flash_success'] = "Campaign queued! " . count($emailableContacts) . " emails are being added to the delivery pipeline.";
            } else {
                $this->campaignModel->updateStatus($id, 'sent'); // Nothing to send
                $_SESSION['flash_error'] = "No active contacts found in the selected target.";
            }

            $this->redirect('index.php?route=campaigns');
        }

        $segmentName = null;
        if (!empty($campaign['segment_id'])) {
            $segmentModel = new \App\Models\Segment();
            $seg = $segmentModel->find($campaign['segment_id']);
            $segmentName = $seg['name'] ?? null;
        }

        $this->render('campaigns/send', [
            'page_title' => 'Launch Campaign',
            'campaign' => $campaign,
            'list_name' => $listModel->find($campaign['list_id'])['name'],
            'segment_name' => $segmentName,
            'recipient_count' => count($contacts)
        ]);
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('index.php?route=campaigns');

        $campaign = $this->campaignModel->find($id);
        if (!$campaign || !in_array($campaign['status'], ['draft', 'queued'])) {
            $_SESSION['flash_error'] = "You cannot edit a campaign that has already started sending.";
            $this->redirect('index.php?route=campaigns');
        }

        $templateModel = new Template();
        $listModel = new ContactList();
        $segmentModel = new \App\Models\Segment();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'template_id' => $_POST['template_id'] ?? 0,
                'list_id' => $_POST['list_id'] ?? 0,
                'segment_id' => $_POST['segment_id'] ? (int)$_POST['segment_id'] : null
            ];
            
            if (!empty($data['name']) && $data['template_id'] > 0 && $data['list_id'] > 0) {
                // Si la campaña estaba "queued" (programada) y la editamos, la regresamos a draft para evitar envíos accidentales
                if ($campaign['status'] === 'queued') {
                    $this->cancel($id, false); // Cancel queue without redirecting
                }
                
                $this->campaignModel->update($id, $data);
                $_SESSION['flash_success'] = "Campaign updated successfully.";
                $this->redirect('index.php?route=campaigns');
            }
        }

        $this->render('campaigns/edit', [
            'page_title' => 'Edit Campaign',
            'campaign' => $campaign,
            'templates' => $templateModel->getAll(),
            'lists' => $listModel->getAll(),
            'segments' => $segmentModel->getAll()
        ]);
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->campaignModel->delete($id);
            $_SESSION['flash_success'] = "Campaign deleted.";
        }
        $this->redirect('index.php?route=campaigns');
    }

    public function cancel($id = null, $redirect = true) {
        $id = $id ?? ($_GET['id'] ?? null);
        if ($id) {
            $campaign = $this->campaignModel->find($id);
            if ($campaign && $campaign['status'] === 'queued') {
                // Delete from queue
                $db = \App\Core\Database::getInstance()->getConnection();
                $db->prepare("DELETE FROM mail_queue WHERE campaign_id = ? AND status = 'pending'")->execute([$id]);
                
                // Revert to draft
                $this->campaignModel->updateStatus($id, 'draft', null);
                
                if ($redirect) {
                    $_SESSION['flash_success'] = "Campaign cancelled and reverted to draft.";
                }
            }
        }
        if ($redirect) {
            $this->redirect('index.php?route=campaigns');
        }
    }

    public function report() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('index.php?route=campaigns');
        }

        $campaign = $this->campaignModel->find($id);
        if (!$campaign) {
            $_SESSION['flash_error'] = "Campaign not found.";
            $this->redirect('index.php?route=campaigns');
        }

        $db = \App\Core\Database::getInstance()->getConnection();

        // 1. Overview Stats
        $stats = [
            'sent' => 0,
            'opened' => 0,
            'clicked' => 0,
            'unsubscribed' => 0,
            'failed' => 0,
            'open_rate' => 0,
            'click_rate' => 0,
            'unsubscribe_rate' => 0
        ];

        // Total Sent
        $stmt = $db->prepare("SELECT COUNT(*) FROM campaign_logs WHERE campaign_id = ?");
        $stmt->execute([$id]);
        $stats['sent'] = (int)$stmt->fetchColumn();

        if ($stats['sent'] > 0) {
            // Unique Opened (either status is opened/clicked or opened_at is set)
            $stmt = $db->prepare("SELECT COUNT(DISTINCT contact_id) FROM campaign_logs WHERE campaign_id = ? AND opened_at IS NOT NULL");
            $stmt->execute([$id]);
            $stats['opened'] = (int)$stmt->fetchColumn();

            // Unique Clicked
            $stmt = $db->prepare("SELECT COUNT(DISTINCT contact_id) FROM campaign_logs WHERE campaign_id = ? AND clicked_at IS NOT NULL");
            $stmt->execute([$id]);
            $stats['clicked'] = (int)$stmt->fetchColumn();

            // Unsubscribed
            $stmt = $db->prepare("SELECT COUNT(DISTINCT contact_id) FROM campaign_logs WHERE campaign_id = ? AND status = 'unsubscribed'");
            $stmt->execute([$id]);
            $stats['unsubscribed'] = (int)$stmt->fetchColumn();

            // Failed
            $stmt = $db->prepare("SELECT COUNT(DISTINCT contact_id) FROM campaign_logs WHERE campaign_id = ? AND status = 'failed'");
            $stmt->execute([$id]);
            $stats['failed'] = (int)$stmt->fetchColumn();

            // Calculate Rates
            $stats['open_rate'] = round(($stats['opened'] / $stats['sent']) * 100, 1);
            $stats['click_rate'] = round(($stats['clicked'] / $stats['sent']) * 100, 1);
            $stats['unsubscribe_rate'] = round(($stats['unsubscribed'] / $stats['sent']) * 100, 1);
        }

        // 2. Link Clicks table
        $stmt = $db->prepare("
            SELECT url, COUNT(*) as total_clicks, COUNT(DISTINCT contact_id) as unique_clicks 
            FROM campaign_clicks 
            WHERE campaign_id = ? 
            GROUP BY url 
            ORDER BY total_clicks DESC
        ");
        $stmt->execute([$id]);
        $linkClicks = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // 3. Recipient Activity Logs
        $stmt = $db->prepare("
            SELECT cl.id as log_id, cl.status, cl.sent_at, cl.opened_at, cl.clicked_at, 
                   c.email, c.first_name, c.last_name 
            FROM campaign_logs cl 
            JOIN contacts c ON cl.contact_id = c.id 
            WHERE cl.campaign_id = ? 
            ORDER BY cl.sent_at DESC
        ");
        $stmt->execute([$id]);
        $recipients = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $listModel = new \App\Models\ContactList();
        $targetList = $listModel->find($campaign['list_id']);

        $this->render('campaigns/report', [
            'page_title' => 'Campaign Report: ' . $campaign['name'],
            'campaign' => $campaign,
            'stats' => $stats,
            'linkClicks' => $linkClicks,
            'recipients' => $recipients,
            'list_name' => $targetList['name'] ?? 'Unknown List'
        ]);
    }
}
