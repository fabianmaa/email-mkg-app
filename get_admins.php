<?php
require_once 'app/Core/Database.php';
define('ROOT_PATH', __DIR__);
use App\Core\Database;

$db = Database::getInstance()->getConnection();

echo "ADMINS:\n";
$stmt = $db->query("SELECT id, username, email FROM admins");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
