<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #f0f2f5; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .subscribe-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { margin-top: 0; font-size: 22px; color: #1c1e21; text-align: center; }
        p { color: #606770; text-align: center; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { background: #1877f2; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; font-size: 16px; margin-top: 10px; }
        button:hover { background: #166fe5; }
    </style>
</head>
<body>
    <div class="subscribe-card">
        <h1>Subscribe</h1>
        <p>Join the <strong><?php echo htmlspecialchars($list['name']); ?></strong> list.</p>
        
        <form action="index.php?route=subscribe/submit" method="POST">
            <input type="hidden" name="list_id" value="<?php echo $list['id']; ?>">
            
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="John" required>
            </div>
            
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Doe">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com" required>
            </div>

            <button type="submit">Subscribe Now</button>
        </form>
    </div>
</body>
</html>
