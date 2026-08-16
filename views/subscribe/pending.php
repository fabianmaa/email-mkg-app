<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #f0f2f5; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .icon { font-size: 50px; color: #1877f2; margin-bottom: 20px; }
        h1 { font-size: 24px; margin-bottom: 10px; }
        p { color: #606770; line-height: 1.5; }
        .email-box { background: #e7f3ff; color: #1877f2; padding: 10px; border-radius: 6px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✉️</div>
        <h1>Check your email</h1>
        <p>We've sent a verification link to:</p>
        <div class="email-box"><?php echo htmlspecialchars($email); ?></div>
        <p style="margin-top: 30px; font-size: 14px;">Please click the link in the email to confirm your subscription.</p>
    </div>
</body>
</html>
