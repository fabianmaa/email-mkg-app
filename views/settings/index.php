        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1><i class="fas fa-cog"></i> Settings</h1>
        </header>

        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert" style="background: #e6fffa; color: #234e52; border-color: #b2f5ea; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert" style="background: #fff5f5; color: #c53030; border-color: #feb2b2; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-server"></i> SMTP Configuration</h3>
                <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Manage your outgoing mail server settings for reliable delivery.</p>
                
                <div style="border-top: 1px solid #eee; padding-top: 15px;">
                    <?php if (empty($smtp_settings)): ?>
                        <p style="color: #999; font-size: 14px;">No SMTP servers configured.</p>
                    <?php else: ?>
                        <?php foreach ($smtp_settings as $smtp): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 10px; background: #f8f9fa; border-radius: 6px;">
                                <div>
                                    <strong style="font-size: 14px;"><?php echo htmlspecialchars($smtp['name']); ?></strong> 
                                    <?php if ($smtp['is_default']): ?>
                                        <span class="status-pill status-active" style="font-size: 9px; margin-left: 5px;">Primary</span>
                                    <?php endif; ?>
                                    <br>
                                    <small style="color: #999; font-family: monospace;"><?php echo htmlspecialchars($smtp['host']); ?>:<?php echo $smtp['port']; ?></small>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <a href="index.php?route=settings/smtp_edit&id=<?php echo $smtp['id']; ?>" class="btn btn-outline" style="padding: 5px 10px;" title="Edit Settings">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?route=settings/smtp_delete&id=<?php echo $smtp['id']; ?>" 
                                       class="btn btn-outline" 
                                       style="padding: 5px 10px; color: #dc3545; border-color: #fee2e2;" 
                                       onclick="return confirm('Are you sure you want to delete this server?')"
                                       title="Delete Server">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <div style="margin-top: 20px;">
                    <a href="index.php?route=settings/smtp_create" class="btn btn-primary" style="width: 100%; justify-content: center;">
                        <i class="fas fa-plus-circle"></i> Add SMTP Server
                    </a>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-vial"></i> Test Email Delivery</h3>
                <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Verify your SMTP configuration by sending a real test message.</p>
                
                <form method="POST" action="index.php?route=settings/test_email">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Recipient Address</label>
                        <input type="email" name="test_email" placeholder="e.g. your-email@domain.com" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px;">
                    </div>
                    <button type="submit" class="btn btn-outline" style="width: 100%; justify-content: center; border-color: var(--primary); color: var(--primary);">
                        <i class="fas fa-paper-plane"></i> Send Test Message
                    </button>
                    <p style="font-size: 11px; color: #999; margin-top: 15px; line-height: 1.4;">
                        <i class="fas fa-info-circle"></i> <strong>Tip:</strong> If using Laragon locally, set host to <code>localhost</code> and port <code>1025</code> to view emails in Mailpit.
                    </p>
                </form>
            </div>

            <div class="card" style="grid-column: span 2; background: linear-gradient(135deg, #1e3a8a, #0f172a); color: white; display: flex; justify-content: space-between; align-items: center; gap: 20px; padding: 25px 30px; border: none;">
                <div style="flex: 1;">
                    <h3 style="color: white; margin-top: 0; display: flex; align-items: center; gap: 10px; margin-bottom: 10px;"><i class="fas fa-magic" style="color: #fbbf24;"></i> Datos de Demostración y Plantillas Premium</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin-bottom: 0; line-height: 1.5;">
                        Carga al instante 3 plantillas de correo con diseños modernos y profesionales (Bienvenida, VIP y Encuesta) junto con sus flujos de automatización activos (por suscripción, formulario y etiqueta VIP).
                    </p>
                </div>
                <div>
                    <a href="index.php?route=settings/seedDemoData" class="btn btn-primary" style="background: #fbbf24; color: #0f172a; font-weight: bold; border: none; padding: 12px 24px; box-shadow: 0 4px 10px rgba(251, 191, 36, 0.3); text-decoration: none; border-radius: 6px; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-rocket"></i> Cargar Datos Premium
                    </a>
                </div>
            </div>
        </div>
