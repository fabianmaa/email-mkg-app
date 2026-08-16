<?php
define('ROOT_PATH', __DIR__);
require_once 'app/Core/Database.php';
$db = App\Core\Database::getInstance()->getConnection();
if (isset($_GET['reset'])) {
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $db->exec("UPDATE admins SET password_hash = '$hash' LIMIT 1");
    echo "<h1>Password reset to: password123</h1>";
}
$admins = $db->query("SELECT username, email FROM admins")->fetchAll(PDO::FETCH_ASSOC);
echo "<h3>Current Users:</h3><pre>" . print_r($admins, true) . "</pre>";
echo "<a href='?reset=1'>Click here to reset password to password123</a>";
