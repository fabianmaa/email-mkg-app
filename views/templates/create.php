<link href="https://unpkg.com/grapesjs/dist/css/grapes.min.css" rel="stylesheet">
<link href="assets/css/email-builder.css?v=2.0" rel="stylesheet">
<script src="https://unpkg.com/grapesjs"></script>
<script src="https://unpkg.com/grapesjs-preset-newsletter"></script>
<script src="assets/js/template-presets.js"></script>
<script src="assets/js/email-builder.js?v=2.0"></script>

        <h1><i class="fas fa-magic"></i> Create Email Template</h1>
        
        <div class="card">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Design your reusable email layout. You can use variables to personalize content for each recipient.</p>
            
            <form method="POST" id="templateForm">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Template Name <span style="color: red;">*</span></label>
                        <input type="text" name="name" placeholder="e.g. Welcome Series" required 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Default Subject Line <span style="color: red;">*</span></label>
                        <input type="text" name="subject" placeholder="Welcome to our list!" required 
                               style="width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-paint-brush"></i> Visual Builder</label>
                    
                    <!-- Premium Top Control Bar -->
                    <div class="builder-topbar">
                        <!-- Group 1: History & Actions -->
                        <div class="builder-topbar-group">
                            <button type="button" class="builder-btn" onclick="builderUndo()" title="Deshacer (Undo)"><i class="fas fa-undo"></i></button>
                            <button type="button" class="builder-btn" onclick="builderRedo()" title="Rehacer (Redo)"><i class="fas fa-redo"></i></button>
                            <button type="button" class="builder-btn" onclick="clearBuilderCanvas()" title="Borrar todo el lienzo" style="color: #dc3545;"><i class="fas fa-trash-alt"></i> Borrar Todo</button>
                        </div>
                        
                        <!-- Group 2: Responsive Viewport Selectors -->
                        <div class="builder-topbar-group">
                            <button type="button" class="builder-btn viewport-btn btn-active" id="device-desktop" onclick="setPreviewDevice('desktop')" title="Vista Escritorio"><i class="fas fa-desktop"></i> Escritorio</button>
                            <button type="button" class="builder-btn viewport-btn" id="device-tablet" onclick="setPreviewDevice('tablet')" title="Vista Tableta"><i class="fas fa-tablet-alt"></i> Tableta</button>
                            <button type="button" class="builder-btn viewport-btn" id="device-mobile" onclick="setPreviewDevice('mobile')" title="Vista Móvil"><i class="fas fa-mobile-alt"></i> Móvil</button>
                        </div>
                        
                        <!-- Group 3: Personalization Tags Dropdown -->
                        <div class="builder-topbar-group">
                            <div class="builder-dropdown">
                                <button type="button" class="builder-btn" style="background: #eef2f7; border-color: #cbd5e1; color: #1e3a8a;"><i class="fas fa-user-tag"></i> Personalizar <i class="fas fa-chevron-down" style="font-size:10px; margin-left: 2px;"></i></button>
                                <div class="builder-dropdown-content">
                                    <button type="button" onclick="insertPersonalizationTag('{{first_name}}')">Nombre (first_name)</button>
                                    <button type="button" onclick="insertPersonalizationTag('{{last_name}}')">Apellido (last_name)</button>
                                    <button type="button" onclick="insertPersonalizationTag('{{email}}')">Email (email)</button>
                                    <button type="button" onclick="insertPersonalizationTag('{{unsubscribe_url}}')">Darse de Baja (unsubscribe_url)</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="gjs">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa;">
                            <tr>
                                <td align="center" style="padding:40px;">
                                    <div style="background:#ffffff; border-radius:8px; padding:30px; max-width:600px; text-align:left; font-family:Arial,Helvetica,sans-serif; color:#333;">
                                        <h2 style="color:#4f46e5; font-family:Arial,Helvetica,sans-serif;">¡Hola, {{first_name}}!</h2>
                                        <p style="font-family:Arial,Helvetica,sans-serif; font-size:16px; line-height:1.6;">Comienza a diseñar tu correo arrastrando bloques desde el panel derecho...</p>
                                        <table cellpadding="0" cellspacing="0"><tr><td style="background-color:#4f46e5;border-radius:6px;"><a href="#" style="display:inline-block;padding:12px 28px;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:6px;">Llamada a la Acción</a></td></tr></table>
                                    </div>
                                    <p style="margin-top:20px; font-size:12px; color:#999; font-family:Arial,Helvetica,sans-serif;">
                                        ¿No deseas recibir estos correos? <a href="{{unsubscribe_url}}" style="color:#666;text-decoration:underline;">Darse de baja</a>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <textarea name="content_html" id="content_html_field" style="display:none;" required></textarea>
                </div>

                <div style="display: flex; align-items: center; gap: 12px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-save"></i> Guardar Plantilla</button>
                    <button type="button" class="btn btn-outline" id="btnPreview" style="padding: 14px 24px;"><i class="fas fa-eye"></i> Vista Previa</button>
                    <a href="index.php?route=templates" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancelar</a>
                </div>
            </form>
        </div>

<div id="previewOverlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:10000;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:12px;width:92%;max-width:900px;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 24px 48px rgba(0,0,0,0.3);">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 24px;border-bottom:1px solid #e2e8f0;">
            <div style="display:flex;align-items:center;gap:12px;font-family:Inter,sans-serif;font-weight:600;font-size:16px;color:#1e293b;"><i class="fas fa-eye" style="color:#4f46e5;"></i> Newsletter Preview</div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button onclick="setPreviewWidth('100%')" class="btn btn-outline" style="padding:6px 14px;font-size:12px;"><i class="fas fa-desktop"></i> Desktop</button>
                <button onclick="setPreviewWidth('375px')" class="btn btn-outline" style="padding:6px 14px;font-size:12px;"><i class="fas fa-mobile-alt"></i> Mobile</button>
                <button onclick="closePreview()" style="background:none;border:none;font-size:20px;cursor:pointer;color:#94a3b8;padding:4px 8px;">&times;</button>
            </div>
        </div>
        <div style="flex:1;overflow:auto;padding:24px;background:#f1f5f9;display:flex;justify-content:center;">
            <iframe id="previewFrame" style="border:1px solid #e2e8f0;border-radius:8px;background:#fff;width:100%;height:70vh;transition:width 0.3s ease;box-shadow:0 4px 12px rgba(0,0,0,0.08);"></iframe>
        </div>
    </div>
</div>

<script>
    const editor = initEmailBuilder('gjs', 'templateForm', 'content_html_field', true);

    // Load preset if specified
    (function() {
        var presetKey = '<?php echo addslashes($preset ?? ''); ?>';
        if (presetKey && typeof EMAIL_PRESETS !== 'undefined' && EMAIL_PRESETS[presetKey]) {
            var preset = EMAIL_PRESETS[presetKey];
            // Wait for editor to fully load, then replace content
            editor.on('load', function() {
                editor.setComponents(preset.html);
                // Auto-fill name and subject fields
                var nameField = document.querySelector('input[name="name"]');
                var subjectField = document.querySelector('input[name="subject"]');
                if (nameField && !nameField.value) nameField.value = preset.name;
                if (subjectField && !subjectField.value) subjectField.value = preset.subject;
            });
        }
    })();

    // Preview
    document.getElementById('btnPreview').addEventListener('click', function() {
        var html = editor.runCommand('gjs-get-inlined-html');
        var overlay = document.getElementById('previewOverlay');
        var frame = document.getElementById('previewFrame');
        overlay.style.display = 'flex';
        frame.style.width = '100%';
        var doc = frame.contentDocument || frame.contentWindow.document;
        doc.open();
        doc.write('<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:0;padding:0;font-family:Arial,sans-serif;}</style></head><body>' + html + '</body></html>');
        doc.close();
    });
    function setPreviewWidth(w) { document.getElementById('previewFrame').style.width = w; }
    function closePreview() { document.getElementById('previewOverlay').style.display = 'none'; }
    document.getElementById('previewOverlay').addEventListener('click', function(e) { if (e.target === this) closePreview(); });
</script>
