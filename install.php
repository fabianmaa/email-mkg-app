<?php
/**
 * Installation Wizard
 * Handles database setup, admin creation, and config generation.
 */

session_start();
define('ROOT_PATH', __DIR__);
$config_file = ROOT_PATH . '/config/config.php';

// Redirect if already installed (prevent re-installation)
if (file_exists($config_file)) {
    die("Application is already installed. Remove config/config.php to reinstall or <a href='index.php'>Go to Dashboard</a>");
}

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// Step Logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 1) { // DB Setup
        $db_host = $_POST['db_host'] ?? 'localhost';
        $db_name = $_POST['db_name'] ?? '';
        $db_user = $_POST['db_user'] ?? '';
        $db_pass = $_POST['db_pass'] ?? '';

        try {
            $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create DB if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `$db_name` ");
            
            // Load and execute database.sql
            $sql = file_get_contents(ROOT_PATH . '/database.sql');
            if ($sql === false) {
                throw new Exception("Could not find database.sql file.");
            }
            $pdo->exec($sql);
            
            $_SESSION['db_config'] = [
                'host' => $db_host,
                'name' => $db_name,
                'user' => $db_user,
                'pass' => $db_pass
            ];
            
            header("Location: install.php?step=2");
            exit;
        } catch (Exception $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    } elseif ($step === 2) { // Admin Account
        $admin_user = $_POST['admin_user'] ?? '';
        $admin_email = $_POST['admin_email'] ?? '';
        $admin_pass = $_POST['admin_pass'] ?? '';

        if (empty($admin_user) || empty($admin_email) || empty($admin_pass)) {
            $error = "All fields are required.";
        } else {
            try {
                $db = $_SESSION['db_config'];
                $pdo = new PDO("mysql:host={$db['host']};dbname={$db['name']}", $db['user'], $db['pass']);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $hash = password_hash($admin_pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)");
                $stmt->execute([$admin_user, $admin_email, $hash]);
                
                // Generate config.php
                $config_content = "<?php\n";
                $config_content .= "return [\n";
                $config_content .= "    'db' => [\n";
                $config_content .= "        'host' => '{$db['host']}',\n";
                $config_content .= "        'name' => '{$db['name']}',\n";
                $config_content .= "        'user' => '{$db['user']}',\n";
                $config_content .= "        'pass' => '{$db['pass']}',\n";
                $config_content .= "    ],\n";
                $config_content .= "    'app' => [\n";
                $config_content .= "        'name' => 'Email Marketing App',\n";
                $config_content .= "        'url' => '" . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . str_replace('/install.php', '', $_SERVER['PHP_SELF']) . "',\n";
                $config_content .= "    ]\n";
                $config_content .= "];\n";
                
                if (!is_dir(ROOT_PATH . '/config')) {
                    mkdir(ROOT_PATH . '/config', 0755, true);
                }
                
                file_put_contents($config_file, $config_content);
                
                $_SESSION['installed'] = true;
                header("Location: install.php?step=3");
                exit;
            } catch (Exception $e) {
                $error = "Error creating admin account: " . $e->getMessage();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Wizard - Step <?php echo $step; ?></title>
    <style>
        body { font-family: -apple-system, system-ui, sans-serif; background: #f0f2f5; color: #1c1e21; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .wizard-container { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }
        h1 { font-size: 24px; margin-bottom: 8px; text-align: center; }
        p.subtitle { color: #65676b; text-align: center; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        input { width: 100%; padding: 10px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { width: 100%; background: #1877f2; color: #fff; padding: 12px; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 8px; }
        button:hover { background: #166fe5; }
        .error { background: #ffebe8; border: 1px solid #dd3c10; padding: 12px; border-radius: 6px; color: #dd3c10; margin-bottom: 16px; font-size: 14px; }
        .success { background: #e7f3ff; border: 1px solid #1877f2; padding: 12px; border-radius: 6px; color: #1877f2; margin-bottom: 16px; font-size: 14px; }
        .footer { text-align: center; margin-top: 24px; font-size: 12px; color: #65676b; }
    </style>
</head>
<body>
    <div class="wizard-container">
        <h1>Setup Wizard</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($step === 1): ?>
            <p class="subtitle">Step 1: Database Configuration</p>
            <form method="POST">
                <div class="form-group">
                    <label>Database Host</label>
                    <input type="text" name="db_host" value="localhost" required>
                </div>
                <div class="form-group">
                    <label>Database Name</label>
                    <input type="text" name="db_name" placeholder="e.g. email_app" required>
                </div>
                <div class="form-group">
                    <label>Database User</label>
                    <input type="text" name="db_user" required>
                </div>
                <div class="form-group">
                    <label>Database Password</label>
                    <input type="password" name="db_pass">
                </div>
                <button type="submit">Connect & Initialize</button>
            </form>

        <?php elseif ($step === 2): ?>
            <p class="subtitle">Step 2: Admin Account</p>
            <form method="POST">
                <div class="form-group">
                    <label>Admin Username</label>
                    <input type="text" name="admin_user" placeholder="admin" required>
                </div>
                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="admin_email" placeholder="admin@example.com" required>
                </div>
                <div class="form-group">
                    <label>Admin Password</label>
                    <input type="password" name="admin_pass" required>
                </div>
                <button type="submit">Finish Installation</button>
            </form>

        <?php elseif ($step === 3): ?>
            <p class="subtitle">Installation Complete!</p>
            <div class="success">
                The application has been successfully configured.
            </div>
            <p style="text-align: center;">You can now access your dashboard.</p>
            <a href="index.php" style="display: block; text-align: center; background: #42b72a; color: #fff; padding: 12px; border-radius: 6px; text-decoration: none; font-weight: 600; margin-top: 16px;">Go to Dashboard</a>
        <?php endif; ?>

        <div class="footer">
            &copy; 2026 Phase 1 Foundation
        </div>
    </div>
</body>
</html>
