<?php
/**
 * Health Check Script
 * Verifies the environment compatibility for Email Marketing App.
 */

header('Content-Type: text/html; charset=utf-8');

$requirements = [
    'php' => [
        'name' => 'PHP Version 8.1+',
        'status' => version_compare(PHP_VERSION, '8.1.0', '>='),
        'current' => PHP_VERSION,
        'critical' => true
    ],
    'pdo' => [
        'name' => 'PDO Extension',
        'status' => extension_loaded('pdo'),
        'current' => extension_loaded('pdo') ? 'Loaded' : 'Missing',
        'critical' => true
    ],
    'pdo_mysql' => [
        'name' => 'PDO MySQL Driver',
        'status' => extension_loaded('pdo_mysql'),
        'current' => extension_loaded('pdo_mysql') ? 'Loaded' : 'Missing',
        'critical' => true
    ],
    'mbstring' => [
        'name' => 'Mbstring Extension',
        'status' => extension_loaded('mbstring'),
        'current' => extension_loaded('mbstring') ? 'Loaded' : 'Missing',
        'critical' => true
    ],
    'curl' => [
        'name' => 'cURL Extension',
        'status' => extension_loaded('curl'),
        'current' => extension_loaded('curl') ? 'Loaded' : 'Missing',
        'critical' => false
    ],
    'openssl' => [
        'name' => 'OpenSSL Extension',
        'status' => extension_loaded('openssl'),
        'current' => extension_loaded('openssl') ? 'Loaded' : 'Missing',
        'critical' => true
    ],
    'json' => [
        'name' => 'JSON Extension',
        'status' => extension_loaded('json'),
        'current' => extension_loaded('json') ? 'Loaded' : 'Missing',
        'critical' => true
    ],
    'writable_config' => [
        'name' => 'Config Directory Writable',
        'status' => is_writable(__DIR__ . '/config') || is_writable(__DIR__),
        'current' => is_writable(__DIR__) ? 'Writable' : 'Not Writable',
        'critical' => true
    ],
    'writable_storage' => [
        'name' => 'Storage Directory Writable',
        'status' => is_writable(__DIR__ . '/storage') || is_writable(__DIR__),
        'current' => is_writable(__DIR__) ? 'Writable' : 'Not Writable',
        'critical' => true
    ]
];

$all_passed = true;
foreach ($requirements as $req) {
    if ($req['critical'] && !$req['status']) {
        $all_passed = false;
        break;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Environment Health Check</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #333; max-width: 800px; margin: 40px auto; padding: 20px; background: #f4f7f6; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { margin-top: 0; color: #2c3e50; }
        .status { font-weight: bold; padding: 4px 8px; border-radius: 4px; font-size: 0.9em; }
        .status-pass { background: #d4edda; color: #155724; }
        .status-fail { background: #f8d7da; color: #721c24; }
        .status-warn { background: #fff3cd; color: #856404; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .alert-error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
    </style>
</head>
<body>
    <div class="card">
        <h1>System Health Check</h1>
        
        <?php if ($all_passed): ?>
            <div class="alert alert-success">
                <strong>SUCCESS:</strong> Your environment meets the hardware requirements. You can proceed to <a href="install.php">install.php</a>.
            </div>
        <?php else: ?>
            <div class="alert alert-error">
                <strong>CRITICAL:</strong> Your environment does not meet some mandatory requirements. Please fix them before proceeding.
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Requirement</th>
                    <th>Status</th>
                    <th>Current</th>
                    <th>Critical</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requirements as $key => $req): ?>
                <tr>
                    <td><?php echo $req['name']; ?></td>
                    <td>
                        <span class="status <?php echo $req['status'] ? 'status-pass' : ($req['critical'] ? 'status-fail' : 'status-warn'); ?>">
                            <?php echo $req['status'] ? 'PASS' : 'FAIL'; ?>
                        </span>
                    </td>
                    <td><?php echo $req['current']; ?></td>
                    <td><?php echo $req['critical'] ? 'Yes' : 'No'; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
