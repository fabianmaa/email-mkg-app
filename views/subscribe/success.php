<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #f0f2f5; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .icon { font-size: 50px; color: #42b72a; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✓</div>
        <h1>Thank you!</h1>
        <p><?php echo isset($message) ? htmlspecialchars($message) : "You have successfully joined the list."; ?></p>
        <p style="color: #666; font-size: 14px;">You can close this window now.</p>
    </div>
</body>
</html>
