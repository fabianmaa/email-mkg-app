<?php
define('ROOT_PATH', __DIR__);
require_once 'app/Core/Database.php';
use App\Core\Database;
$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT content_html FROM templates LIMIT 1");
$template = $stmt->fetchColumn();
echo "TEMPLATE HTML:\n$template\n\n";

$body = $template;
$baseUrl = 'http://email-mkg-app.test/index.php';
$logId = 123;
$body = preg_replace_callback('/href=([\'"]?)([^>\'"]+)\1/i', function($matches) use ($baseUrl, $logId) {
    echo "REGEX MATCHED: " . $matches[0] . "\n";
    return $matches[0];
}, $body);
echo "Done regex.\n";
