<?php
/**
 * Seeder Script for Premium Default Templates & Marketing Automations
 */

define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
require_once APP_PATH . '/Core/Autoloader.php';
\App\Core\Autoloader::register();

use App\Core\Database;

function seedPremiumDemoData() {
    $db = Database::getInstance()->getConnection();

    // 1. Clean up existing demo templates to prevent duplicates, preserving other templates (like test template 1)
    $db->exec("DELETE FROM templates WHERE name IN ('Welcome & Getting Started', 'VIP Exclusive Benefits', 'Feedback Survey')");

    // Welcome HTML
    $welcomeHtml = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>¡Te damos la bienvenida!</title>
  <style>
    body { background-color: #f6f9fc; font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
    .wrapper { background-color: #f6f9fc; padding: 40px 20px; }
    .container { background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); margin: 0 auto; max-width: 600px; overflow: hidden; }
    .header { background: linear-gradient(135deg, #1e3a8a, #3b82f6); padding: 40px 20px; text-align: center; color: #ffffff; }
    .header h1 { margin: 0; font-size: 28px; font-weight: 700; letter-spacing: -0.02em; }
    .content { padding: 40px 30px; color: #334155; line-height: 1.6; }
    .content h2 { color: #1e293b; font-size: 20px; margin-top: 0; font-weight: 600; }
    .content p { font-size: 16px; margin-bottom: 24px; }
    .cta-button { background-color: #3b82f6; border-radius: 6px; color: #ffffff !important; display: inline-block; font-size: 16px; font-weight: bold; padding: 14px 28px; text-decoration: none; margin-bottom: 24px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2); }
    .features-list { background-color: #f8fafc; border-radius: 8px; padding: 20px; margin-bottom: 24px; list-style: none; padding-left: 0; }
    .features-list li { margin-bottom: 12px; font-size: 14px; display: flex; align-items: center; gap: 10px; color: #475569; }
    .features-list li::before { content: "✓"; color: #10b981; font-weight: bold; margin-right: 8px; }
    .footer { background-color: #f8fafc; padding: 24px 30px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    .footer a { color: #3b82f6; text-decoration: none; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="container">
      <div class="header">
        <h1>¡Hola, {{first_name}}!</h1>
      </div>
      <div class="content">
        <h2>¡Te damos la bienvenida a nuestra comunidad!</h2>
        <p>Estamos muy emocionados de tenerte con nosotros. En nuestro boletín mensual compartiremos consejos de primer nivel, actualizaciones exclusivas y las mejores guías para ayudarte a potenciar tus proyectos.</p>
        
        <p>Para comenzar, te recomendamos explorar nuestro panel y configurar tus primeras campañas:</p>
        
        <div style="text-align: center;">
          <a href="http://email-mkg-app.test" class="cta-button">Acceder a mi Cuenta</a>
        </div>

        <p>Esto es lo que puedes hacer con nuestra plataforma a partir de hoy:</p>
        <ul class="features-list">
          <li><strong>Diseño Dinámico:</strong> Crea y edita segmentos de audiencia avanzados en segundos.</li>
          <li><strong>Formularios a Medida:</strong> Capta leads directamente desde tu sitio web.</li>
          <li><strong>Automatización:</strong> Deja que nuestro motor envíe emails basados en disparadores.</li>
        </ul>

        <p>Si tienes alguna duda o sugerencia, simplemente responde a este correo. ¡Estamos aquí para ayudarte!</p>
        <p>Un saludo,<br>El equipo de Email Marketing App</p>
      </div>
      <div class="footer">
        <p>Recibes este correo porque te suscribiste a nuestro boletín.</p>
        <p><a href="{{unsubscribe_url}}">Darse de baja / Unsubscribe</a></p>
      </div>
    </div>
  </div>
</body>
</html>';

    // VIP HTML
    $vipHtml = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso Exclusivo VIP</title>
  <style>
    body { background-color: #0f172a; font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
    .wrapper { background-color: #0f172a; padding: 40px 20px; }
    .container { background-color: #1e293b; border-radius: 12px; border: 1px solid #334155; margin: 0 auto; max-width: 600px; overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3); }
    .header { background: linear-gradient(135deg, #b45309, #d97706); padding: 50px 20px; text-align: center; color: #ffffff; }
    .header h1 { margin: 0; font-size: 30px; font-weight: 800; letter-spacing: -0.03em; text-transform: uppercase; }
    .badge { display: inline-block; background: rgba(255, 255, 255, 0.2); padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 0.1em; }
    .content { padding: 40px 30px; color: #cbd5e1; line-height: 1.6; }
    .content h2 { color: #ffffff; font-size: 22px; margin-top: 0; font-weight: 700; }
    .content p { font-size: 16px; margin-bottom: 24px; }
    .cta-button { background-color: #d97706; border-radius: 6px; color: #ffffff !important; display: inline-block; font-size: 16px; font-weight: bold; padding: 14px 32px; text-decoration: none; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3); text-transform: uppercase; letter-spacing: 0.05em; }
    .exclusive-box { background-color: rgba(255, 255, 255, 0.03); border: 1px dashed #d97706; border-radius: 8px; padding: 20px; margin-bottom: 24px; text-align: center; }
    .exclusive-box span { font-size: 13px; color: #94a3b8; display: block; margin-bottom: 8px; }
    .exclusive-box strong { font-size: 24px; color: #fbbf24; letter-spacing: 0.1em; }
    .footer { background-color: #0f172a; padding: 24px 30px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #1e293b; }
    .footer a { color: #d97706; text-decoration: none; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="container">
      <div class="header">
        <span class="badge">Miembro VIP</span>
        <h1>¡Hola, {{first_name}}!</h1>
      </div>
      <div class="content">
        <h2>Tenemos una sorpresa exclusiva para ti</h2>
        <p>Queremos agradecerte por ser uno de nuestros clientes más valiosos. Tu estatus VIP te otorga acceso prioritario a todas nuestras novedades y promociones especiales.</p>
        
        <div class="exclusive-box">
          <span>Usa este cupón de descuento del 25% en tu próxima compra:</span>
          <strong>VIP25PERCENT</strong>
        </div>

        <p>Este código es de un solo uso y será válido durante los próximos 15 días.</p>
        
        <div style="text-align: center;">
          <a href="http://email-mkg-app.test" class="cta-button">Canjear Beneficio</a>
        </div>

        <p>Gracias por tu confianza y preferencia constante.</p>
        <p>Atentamente,<br>El equipo VIP</p>
      </div>
      <div class="footer">
        <p>Recibes este correo exclusivo debido a tu estatus de Cliente VIP.</p>
        <p><a href="{{unsubscribe_url}}">Darse de baja / Unsubscribe</a></p>
      </div>
    </div>
  </div>
</body>
</html>';

    // Feedback HTML
    $feedbackHtml = '<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>¿Cómo va todo?</title>
  <style>
    body { background-color: #f1f5f9; font-family: \'Helvetica Neue\', Helvetica, Arial, sans-serif; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
    .wrapper { background-color: #f1f5f9; padding: 40px 20px; }
    .container { background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); margin: 0 auto; max-width: 600px; overflow: hidden; border-top: 5px solid #10b981; }
    .content { padding: 40px 35px; color: #334155; line-height: 1.6; }
    .content h2 { color: #0f172a; font-size: 22px; margin-top: 0; font-weight: 700; letter-spacing: -0.01em; }
    .content p { font-size: 16px; margin-bottom: 24px; }
    .ratings-container { display: block; margin: 30px 0; text-align: center; }
    .rating-link { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; color: #475569; display: inline-block; font-size: 18px; font-weight: bold; padding: 12px 18px; text-decoration: none; margin: 0 4px; transition: all 0.2s; }
    .rating-link:hover { background-color: #10b981; color: #ffffff; border-color: #10b981; }
    .footer { background-color: #f8fafc; padding: 24px 35px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; }
    .footer a { color: #10b981; text-decoration: none; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="container">
      <div class="content">
        <h2>Hola, {{first_name}}:</h2>
        <p>Esperamos que estés disfrutando tu experiencia en nuestra plataforma. Nos encantaría saber cómo va todo y recibir tus comentarios sinceros para seguir mejorando día a día.</p>
        
        <p>¿Qué tan útil te ha parecido la plataforma hasta ahora? (1 = Poco útil, 5 = Excelente):</p>
        
        <div class="ratings-container">
          <a href="http://email-mkg-app.test?rating=1" class="rating-link">1</a>
          <a href="http://email-mkg-app.test?rating=2" class="rating-link">2</a>
          <a href="http://email-mkg-app.test?rating=3" class="rating-link">3</a>
          <a href="http://email-mkg-app.test?rating=4" class="rating-link">4</a>
          <a href="http://email-mkg-app.test?rating=5" class="rating-link">5</a>
        </div>

        <p>Tus respuestas son totalmente anónimas y nos ayudan a priorizar nuevas características.</p>
        <p>¡Gracias por tu valioso tiempo!</p>
        <p>Saludos cordiales,<br>El equipo de Soporte y Producto</p>
      </div>
      <div class="footer">
        <p>Has recibido este correo porque eres usuario de nuestra plataforma.</p>
        <p><a href="{{unsubscribe_url}}">Darse de baja / Unsubscribe</a></p>
      </div>
    </div>
  </div>
</body>
</html>';

    // Insert templates
    $stmt = $db->prepare("INSERT INTO templates (name, subject, content_html, content_text) VALUES (?, ?, ?, ?)");
    
    $stmt->execute([
        'Welcome & Getting Started',
        '¡Te damos la bienvenida a nuestra comunidad, {{first_name}}!',
        $welcomeHtml,
        '¡Hola, {{first_name}}! Te damos la bienvenida a nuestra comunidad. Accede a tu cuenta aquí: http://email-mkg-app.test'
    ]);
    $welcomeTemplateId = $db->lastInsertId();

    $stmt->execute([
        'VIP Exclusive Benefits',
        '¡Sorpresa exclusiva para ti, {{first_name}}! 🌟',
        $vipHtml,
        '¡Hola, {{first_name}}! Tienes un cupón de 25% de descuento exclusivo: VIP25PERCENT'
    ]);
    $vipTemplateId = $db->lastInsertId();

    $stmt->execute([
        'Feedback Survey',
        '¿Cómo va tu experiencia, {{first_name}}? Nos interesa tu opinión',
        $feedbackHtml,
        'Hola, {{first_name}}: ¿Qué te ha parecido la plataforma? Valóranos del 1 al 5 en http://email-mkg-app.test'
    ]);
    $feedbackTemplateId = $db->lastInsertId();

    // 3. Ensure List exists
    $stmt = $db->prepare("SELECT id FROM lists WHERE name = ?");
    $stmt->execute(['Newsletter Subscriber List']);
    $listId = $stmt->fetchColumn();
    if (!$listId) {
        $db->prepare("INSERT INTO lists (name, description) VALUES (?, ?)")->execute([
            'Newsletter Subscriber List',
            'Lista principal de suscriptores al boletín y captación de leads.'
        ]);
        $listId = $db->lastInsertId();
    }

    // 4. Ensure Tag exists
    $stmt = $db->prepare("SELECT id FROM tags WHERE name = ?");
    $stmt->execute(['VIP']);
    $tagId = $stmt->fetchColumn();
    if (!$tagId) {
        $db->prepare("INSERT INTO tags (name) VALUES (?)")->execute(['VIP']);
        $tagId = $db->lastInsertId();
    }

    // 5. Ensure Form exists
    $stmt = $db->prepare("SELECT id FROM forms WHERE name = ?");
    $stmt->execute(['Newsletter Sign-up Form']);
    $formId = $stmt->fetchColumn();
    if (!$formId) {
        $db->prepare("INSERT INTO forms (name, list_id, theme_color, button_text, success_message, status) VALUES (?, ?, ?, ?, ?, ?)")->execute([
            'Newsletter Sign-up Form',
            $listId,
            '#1e3a8a',
            'Unirse al Boletín',
            '¡Gracias por registrarte! Revisa tu bandeja de entrada para comenzar.',
            'active'
        ]);
        $formId = $db->lastInsertId();

        // Insert form fields
        $stmtField = $db->prepare("INSERT INTO form_fields (form_id, field_name, label_text, is_required, sort_order) VALUES (?, ?, ?, ?, ?)");
        $stmtField->execute([$formId, 'email', 'Correo Electrónico', 1, 0]);
        $stmtField->execute([$formId, 'first_name', 'Nombre', 1, 1]);
        $stmtField->execute([$formId, 'last_name', 'Apellido', 0, 2]);
    }

    // 6. Clean up existing demo automations to prevent duplicate stackups, while preserving others
    $db->exec("DELETE FROM automations WHERE name IN ('Welcome Flow (List Join)', 'Welcome Flow (Form Submit)', 'VIP Rewards Trigger')");

    // 7. Insert Automations
    $stmtAut = $db->prepare("INSERT INTO automations (name, trigger_type, trigger_value, template_id, delay_value, delay_unit, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // Auto 1: List Join
    $stmtAut->execute([
        'Welcome Flow (List Join)',
        'list_join',
        (string)$listId,
        $welcomeTemplateId,
        0,
        'minutes',
        'active'
    ]);

    // Auto 2: Form Submit
    $stmtAut->execute([
        'Welcome Flow (Form Submit)',
        'form_submit',
        (string)$formId,
        $welcomeTemplateId,
        0,
        'minutes',
        'active'
    ]);

    // Auto 3: Tag Added
    $stmtAut->execute([
        'VIP Rewards Trigger',
        'tag_added',
        (string)$tagId,
        $vipTemplateId,
        10,
        'minutes',
        'active'
    ]);

    return true;
}
