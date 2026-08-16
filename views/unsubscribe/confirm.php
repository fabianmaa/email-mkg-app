<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #f8f9fa; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; max-width: 450px; }
        h1 { color: #212529; font-size: 24px; margin-bottom: 20px; }
        p { color: #6c757d; line-height: 1.6; margin-bottom: 30px; }
        .email { font-weight: bold; color: #212529; }
        .btn { display: inline-block; padding: 12px 24px; background: #dc3545; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; border: none; cursor: pointer; transition: background 0.2s; }
        .btn:hover { background: #c82333; }
        .cancel-link { display: block; margin-top: 15px; color: #6c757d; text-decoration: none; font-size: 14px; }
        .cancel-link:hover { text-decoration: underline; color: #495057; }
    </style>
</head>
<body>
    <div class="card">
        <h1>¿Darte de baja?</h1>
        <p>Estás a punto de dar de baja el correo:<br><span class="email"><?php echo htmlspecialchars($email); ?></span></p>
        <p>Dejarás de recibir nuestras campañas y boletines.</p>
        
        <form action="index.php?route=unsubscribe/process" method="POST">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <?php if (!empty($log_id)): ?>
                <input type="hidden" name="log_id" value="<?php echo htmlspecialchars($log_id); ?>">
            <?php endif; ?>
            <button type="submit" class="btn">Sí, darme de baja</button>
        </form>
        
        <a href="#" onclick="window.close(); return false;" class="cancel-link">Cancelar y mantener mi suscripción</a>
    </div>
</body>
</html>
