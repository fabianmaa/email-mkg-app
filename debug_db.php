<?php
require_once 'app/Core/Database.php';
define('ROOT_PATH', __DIR__);
use App\Core\Database;

$db = Database::getInstance()->getConnection();

echo "SMTP Settings:\n";
$stmt = $db->query("SELECT host, port, username, password FROM smtp_settings");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
