<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $page_title; ?></title>
    <style>
        body { font-family: -apple-system, sans-serif; background: #f8f9fa; margin: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-align: center; max-width: 450px; }
        h1 { color: #212529; font-size: 24px; }
        p { color: #6c757d; line-height: 1.6; }
        .email { font-weight: bold; color: #212529; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Lo sentimos mucho</h1>
        <p>Has sido dado de baja correctamente de nuestra lista de correo para: <br><span class="email"><?php echo htmlspecialchars($email); ?></span></p>
        <p>No volverás a recibir noticias nuestras en esta dirección. Si fue un error o cambiaste de opinión, no hay problema.</p>
        <?php if (!empty($list_id) && $list_id > 0): ?>
            <a href="index.php?route=subscribe&list=<?php echo $list_id; ?>" class="btn" style="display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; margin-top: 15px;">Suscríbete nuevamente aquí</a>
        <?php endif; ?>
    </div>
</body>
</html>
