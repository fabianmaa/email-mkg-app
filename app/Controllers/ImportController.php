<?php
/**
 * Import Controller
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Contact;
use App\Models\Tag;
use App\Models\ContactList;

class ImportController extends Controller {
    public function index() {
        $listModel = new ContactList();
        $this->render('import/index', [
            'page_title' => 'Import Contacts',
            'lists' => $listModel->getAll()
        ]);
    }

    public function downloadTemplate() {
        $customFieldModel = new \App\Models\CustomField();
        $customFields = $customFieldModel->getAll();

        $headers = ['email', 'first_name', 'last_name', 'phone', 'company', 'job_title', 'country', 'city'];
        foreach ($customFields as $field) {
            $headers[] = $field['name'];
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=contacts_template.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, $headers);
        
        // Add a sample row (optional)
        $sample = ['john@example.com', 'John', 'Doe', '555-0123', 'Acme Corp', 'Manager', 'USA', 'New York'];
        foreach ($customFields as $field) {
            $sample[] = ''; // Empty for custom fields in sample
        }
        fputcsv($output, $sample);
        
        fclose($output);
        exit;
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
            // Consent verification
            if (!isset($_POST['consent']) || $_POST['consent'] != '1') {
                $_SESSION['flash_error'] = "You must confirm the consent of your contacts before importing.";
                $this->redirect('index.php?route=import');
            }

            $file = $_FILES['csv_file']['tmp_name'];
            $listId = $_POST['list_id'] ?? 0;
            $duplicateAction = $_POST['duplicate_action'] ?? 'update';
            
            if (($handle = fopen($file, "r")) !== FALSE) {
                $contactModel = new Contact();
                $listModel = new ContactList();
                
                $headerRow = fgetcsv($handle, 1000, ",");
                if (!$headerRow) {
                    $_SESSION['flash_error'] = "CSV file is empty or invalid.";
                    $this->redirect('index.php?route=import');
                }

                // Clean headers
                $headers = array_map(function($h) { return strtolower(trim(preg_replace('/[^A-Za-z0-9_]/', '', $h))); }, $headerRow);
                $emailIndex = array_search('email', $headers);
                
                if ($emailIndex === false) {
                    $_SESSION['flash_error'] = "The CSV must contain an 'email' column.";
                    $this->redirect('index.php?route=import');
                }

                $coreFieldsList = ['first_name', 'last_name', 'phone', 'company', 'job_title', 'country', 'city'];
                
                $imported = 0;
                $skipped = 0;
                $updated = 0;

                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    $email = trim($data[$emailIndex] ?? '');
                    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $skipped++;
                        continue;
                    }

                    // Extract core data based on headers
                    $coreData = ['email' => $email];
                    $customData = [];

                    foreach ($headers as $index => $colName) {
                        if ($index === $emailIndex) continue;
                        $value = trim($data[$index] ?? '');
                        
                        if (in_array($colName, $coreFieldsList)) {
                            $coreData[$colName] = $value;
                        } else {
                            $customData[$colName] = $value;
                        }
                    }

                    $existing = $contactModel->findByEmail($email);
                    $contactId = null;

                    if ($existing) {
                        if ($duplicateAction === 'skip') {
                            $skipped++;
                            continue;
                        } else {
                            // Update
                            $contactId = $existing['id'];
                            $this->contactModel->update($contactId, $coreData);
                            $updated++;
                        }
                    } else {
                        // Create
                        $coreData['status'] = 'active';
                        $coreData['unsubscribe_token'] = bin2hex(random_bytes(16));
                        $contactId = $contactModel->create($coreData);
                        $imported++;
                    }

                    // Save Custom Fields
                    if ($contactId && !empty($customData)) {
                        $contactModel->saveCustomFields($contactId, $customData);
                    }

                    // Add to list if selected
                    if ($contactId && $listId > 0) {
                        try {
                            $listModel->addContact($listId, $contactId);
                        } catch (\Exception $e) {
                            // Already in list, ignore
                        }
                    }
                }
                fclose($handle);
                
                $_SESSION['flash_success'] = "Import complete! $imported added, $updated updated, $skipped skipped.";
                $this->redirect('index.php?route=contacts');
            }
        }
        $this->redirect('index.php?route=import');
    }
}
