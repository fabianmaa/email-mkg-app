<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Email App'; ?> - Professional Email Marketing</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;       /* Indigo 600 */
            --primary-hover: #4338ca; /* Indigo 700 */
            --sidebar-bg: #0f172a;    /* Slate 900 */
            --sidebar-hover: #1e293b; /* Slate 800 */
            --main-bg: #f8fafc;       /* Slate 50 */
            --text-dark: #0f172a;     /* Slate 900 */
            --text-gray: #475569;     /* Slate 600 */
            --text-muted: #94a3b8;    /* Slate 400 */
            --border-color: #e2e8f0;  /* Slate 200 */
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --danger: #ef4444;        /* Red 500 */
        }
        
        * { box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; margin: 0; background: var(--main-bg); display: flex; color: var(--text-dark); antialiased; -webkit-font-smoothing: antialiased; }
        
        /* Sidebar Styles */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; box-sizing: border-box; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px 24px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar h2 { margin: 0; font-size: 20px; font-weight: 700; display: flex; align-items: center; gap: 12px; letter-spacing: -0.025em; }
        .sidebar h2 i { color: #818cf8; font-size: 24px; }
        
        .user-info { display: flex; align-items: center; gap: 12px; padding: 20px 24px; background: rgba(0,0,0,0.1); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .user-avatar { width: 32px; height: 32px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 14px; }
        .user-details { display: flex; flex-direction: column; }
        .user-details strong { font-size: 14px; font-weight: 500; }
        .user-details span { font-size: 11px; color: var(--text-muted); }

        nav { padding: 24px 16px; flex: 1; overflow-y: auto; }
        nav ul { list-style: none; padding: 0; margin: 0; }
        nav li { margin-bottom: 4px; }
        nav a { 
            color: #cbd5e1; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 500;
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        nav a i { font-size: 16px; width: 20px; text-align: center; color: #94a3b8; transition: color 0.2s ease; }
        nav a:hover { color: white; background: var(--sidebar-hover); }
        nav a:hover i { color: white; }
        nav a.active { color: white; background: var(--primary); font-weight: 600; }
        nav a.active i { color: rgba(255,255,255,0.8); }
        
        .nav-section { margin-top: 24px; color: #64748b; font-size: 11px; font-weight: 600; text-transform: uppercase; padding: 0 16px 8px; letter-spacing: 0.05em; }

        /* Main Content Styles */
        .main { margin-left: 260px; padding: 40px 48px; flex: 1; min-height: 100vh; }
        
        /* Typography */
        h1, h2, h3 { color: var(--text-dark); letter-spacing: -0.025em; }
        h1 { font-size: 28px; font-weight: 700; margin-top: 0; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
        
        /* Card Styles */
        .card { background: white; padding: 24px; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: var(--card-shadow); margin-bottom: 24px; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .card-header h3 { margin: 0; font-size: 16px; font-weight: 600; }
        
        /* Button Styles */
        .btn { padding: 10px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid transparent; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05); }
        .btn i { font-size: 13px; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-outline { border: 1px solid var(--border-color); color: var(--text-gray); background: white; }
        .btn-outline:hover { background: #f1f5f9; color: var(--text-dark); border-color: #cbd5e1; }
        .btn-danger { color: var(--danger); background: #fef2f2; border: 1px solid #fecaca; }
        .btn-danger:hover { background: #fee2e2; border-color: #fca5a5; }
        
        /* Table Styles */
        table { width: 100%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 8px; }
        th, td { padding: 16px; text-align: left; border-bottom: 1px solid var(--border-color); font-size: 14px; }
        th { background: #f8fafc; color: var(--text-gray); font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; padding-top: 12px; padding-bottom: 12px; }
        th:first-child { border-top-left-radius: 8px; } th:last-child { border-top-right-radius: 8px; }
        tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.15s ease; }
        tbody tr:hover { background: #f8fafc; }
        
        /* Status Pills */
        .status-pill { padding: 4px 10px; border-radius: full; background:#e2e8f0; color:#475569; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.025em; border-radius: 9999px; display: inline-block; }
        .status-active, .status-sent, .status-subscribed { background: #dcfce7; color: #166534; }
        .status-draft, .status-pending { background: #f1f5f9; color: #475569; }
        .status-queued { background: #fef9c3; color: #854d0e; }
        .status-sending { background: #dbeafe; color: #1e40af; }
        .status-unsubscribed { background: #fee2e2; color: #991b1b; }

        /* Progress Bar */
        .progress-container { background: #f1f5f9; border-radius: 999px; height: 8px; width: 100%; margin-top: 8px; overflow: hidden; }
        .progress-bar { background: var(--primary); height: 100%; transition: width 0.5s ease; border-radius: 999px; }

        /* Alerts */
        .alert { border: 1px solid #a7f3d0; background: #ecfdf5; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; display: flex; align-items: center; gap: 12px; font-weight: 500; }
        .alert-error { border: 1px solid #fecaca; background: #fef2f2; color: #991b1b; }

        /* Inputs */
        input[type="text"], input[type="email"], input[type="password"], textarea, select {
            width: 100%; padding: 10px 12px; border: 1px solid var(--border-color); border-radius: 6px; font-size: 14px; font-family: 'Inter', sans-serif; transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
        label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 500; color: var(--text-dark); }
        .form-group { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-paper-plane"></i> Email App</h2>
        </div>
        <div class="user-info">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['admin_user'] ?? 'A', 0, 1)); ?></div>
            <div class="user-details">
                <strong><?php echo htmlspecialchars($_SESSION['admin_user'] ?? 'Admin'); ?></strong>
                <span>Administrator</span>
            </div>
        </div>
        <nav>
            <?php $curr_route = $_GET['route'] ?? 'dashboard'; ?>
            <ul>
                <li><a href="index.php?route=dashboard" class="<?php echo $curr_route === 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                
                <div class="nav-section">Audience</div>
                <li><a href="index.php?route=contacts" class="<?php echo str_starts_with($curr_route, 'contacts') ? 'active' : ''; ?>"><i class="fas fa-users"></i> Contacts</a></li>
                <li><a href="index.php?route=lists" class="<?php echo str_starts_with($curr_route, 'lists') ? 'active' : ''; ?>"><i class="fas fa-list-ul"></i> Email Lists</a></li>
                <li><a href="index.php?route=tags" class="<?php echo str_starts_with($curr_route, 'tags') ? 'active' : ''; ?>"><i class="fas fa-tags"></i> Tags</a></li>
                <li><a href="index.php?route=customFields" class="<?php echo str_starts_with($curr_route, 'customFields') ? 'active' : ''; ?>"><i class="fas fa-sliders-h"></i> Custom Fields</a></li>
                <li><a href="index.php?route=segments" class="<?php echo str_starts_with($curr_route, 'segments') ? 'active' : ''; ?>"><i class="fas fa-filter"></i> Segments</a></li>
                <li><a href="index.php?route=forms" class="<?php echo str_starts_with($curr_route, 'forms') ? 'active' : ''; ?>"><i class="fas fa-wpforms"></i> Forms</a></li>
                
                <div class="nav-section">Content</div>
                <li><a href="index.php?route=templates" class="<?php echo str_starts_with($curr_route, 'templates') ? 'active' : ''; ?>"><i class="fas fa-layer-group"></i> Templates</a></li>
                <li><a href="index.php?route=campaigns" class="<?php echo str_starts_with($curr_route, 'campaigns') ? 'active' : ''; ?>"><i class="fas fa-bullhorn"></i> Campaigns</a></li>
                <li><a href="index.php?route=automations" class="<?php echo str_starts_with($curr_route, 'automations') ? 'active' : ''; ?>"><i class="fas fa-magic"></i> Automations</a></li>
                
                <li style="margin-top: 24px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 16px;">
                    <a href="index.php?route=settings" class="<?php echo $curr_route === 'settings' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a>
                </li>
                <li><a href="index.php?route=auth/logout" style="color: #fca5a5;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>
    <div class="main">
        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert"><i class="fas fa-check-circle"></i> <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
        <?php endif; ?>
