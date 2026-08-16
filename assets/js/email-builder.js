/**
 * Email Builder — Premium Overhauled Drag & Drop Engine
 * Shared logic for GrapesJS with Mailchimp-grade blocks and light theme UX
 */
function initEmailBuilder(containerId, formId, hiddenFieldId, existingHtml) {
    const editor = grapesjs.init({
        container: '#' + containerId,
        fromElement: !!existingHtml,
        height: '650px',
        width: 'auto',
        storageManager: false,
        deviceManager: {
            devices: [
                { id: 'desktop', name: 'Desktop', width: '' },
                { id: 'tablet', name: 'Tablet', width: '768px', widthMedia: '768px' },
                { id: 'mobile', name: 'Mobile', width: '375px', widthMedia: '375px' }
            ]
        },
        plugins: ['grapesjs-preset-newsletter'],
        pluginsOpts: {
            'grapesjs-preset-newsletter': {
                modalTitleImport: 'Import HTML Template',
                inlineCss: true
            }
        }
    });

    const bm = editor.BlockManager;

    // Remove old blocks to register our overhauled presets
    ['sect100','sect50','sect30','sect37','button','divider','text','text-sect','image','quote','grid-items','list-items','video','header-block','footer-block','article','article-img','article-side','product-card','product-grid','stats-block'].forEach(id => {
        try { bm.remove(id); } catch(e) {}
    });

    // Premium SVGs for blocks
    const I = {
        text: '<svg viewBox="0 0 24 24"><path d="M5 4v3h5.5v12h3V7H19V4H5z"/></svg>',
        image: '<svg viewBox="0 0 24 24"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg>',
        button: '<svg viewBox="0 0 24 24"><path d="M19 7H5c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zm0 8H5V9h14v6z"/><path d="M8 11h8v2H8z"/></svg>',
        divider: '<svg viewBox="0 0 24 24"><path d="M2 11h20v2H2z"/></svg>',
        spacer: '<svg viewBox="0 0 24 24"><path d="M12 4l-4 4h3v8H8l4 4 4-4h-3V8h3z"/></svg>',
        video: '<svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14z"/><path d="M10 8l6 4-6 4z"/></svg>',
        social: '<svg viewBox="0 0 24 24"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/></svg>',
        quote: '<svg viewBox="0 0 24 24"><path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"/></svg>',
        header: '<svg viewBox="0 0 24 24"><path d="M12 2L2 7v1h20V7L12 2zm0 2.26L17.47 7H6.53L12 4.26zM2 19v2h20v-2H2zm2-2h16v-7H4v7zm2-5h12v3H6v-3z"/></svg>',
        footer: '<svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4v-4h16v4zm0-6H4V6h16v6z"/></svg>',
        hero: '<svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 14H6v-2h12v2zm0-4H6v-2h12v2zm0-4H6V7h12v2z"/></svg>',
        article: '<svg viewBox="0 0 24 24"><path d="M4 4h16v2H4zm0 4h10v2H4zm0 4h16v2H4zm0 4h10v2H4z"/></svg>',
        product: '<svg viewBox="0 0 24 24"><rect x="5" y="2" width="14" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M7 18h10v2H7zm2 3h6v1H9z"/></svg>',
        stats: '<svg viewBox="0 0 24 24"><path d="M4 4h4v16H4zm6 6h4v10h-4zm6 3h4v7h-4z"/></svg>',
        coupon: '<svg viewBox="0 0 24 24"><path d="M20 12c0-1.1.9-2 2-2V8c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v2c1.1 0 2 .9 2 2s-.9 2-2 2v2c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-2c-1.1 0-2-.9-2-2zm-2 4H6v-1.5h12V16zm0-3H6v-1.5h12V13zm0-3H6V8.5h12V10z"/></svg>',
        s1: '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        s2: '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="8" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="13" y="5" width="8" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        s3: '<svg viewBox="0 0 24 24"><rect x="2" y="5" width="6" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="9" y="5" width="6" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="16" y="5" width="6" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>',
        s37: '<svg viewBox="0 0 24 24"><rect x="3" y="5" width="6" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="11" y="5" width="10" height="14" rx="1" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>'
    };

    function lbl(icon, name) { return icon + '<div class="gjs-block-label">' + name + '</div>'; }

    // ===== 1. LAYOUT CATEGORY =====
    bm.add('sect100', { label: lbl(I.s1,'1 Column'), category:'Layout',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto 10px;padding:5px;width:100%;"><tr><td style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td></tr></table>' });
    bm.add('sect50', { label: lbl(I.s2,'2 Columns'), category:'Layout',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto 10px;padding:5px;width:100%;"><tr><td width="50%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td><td width="50%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td></tr></table>' });
    bm.add('sect30', { label: lbl(I.s3,'3 Columns'), category:'Layout',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto 10px;padding:5px;width:100%;"><tr><td width="33.33%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td><td width="33.33%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td><td width="33.33%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td></tr></table>' });
    bm.add('sect37', { label: lbl(I.s37,'Sidebar'), category:'Layout',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto 10px;padding:5px;width:100%;"><tr><td width="30%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td><td width="70%" style="padding:0;margin:0;vertical-align:top;min-height:50px;height:50px;" valign="top"></td></tr></table>' });

    // ===== 2. BASIC CONTENT CATEGORY =====
    bm.add('text', { label: lbl(I.text,'Text'), category:'Basic Content', activate:true,
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td data-gjs-type="text" style="padding:15px 20px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#333333;">Escribe tu contenido aquí. Puedes dar formato de <b>negrita</b>, <i>itálica</i> e insertar <a href="#" style="color:#4f46e5;">enlaces personalizados</a>.</td></tr></table>' });

    bm.add('image', { label: lbl(I.image,'Image'), category:'Basic Content', activate:true,
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:15px;"><img src="https://placehold.co/600x338/f1f5f9/64748b?text=Imagen+Demo" alt="Image" width="100%" style="max-width:600px;width:100%;height:auto;display:block;border-radius:8px;" /></td></tr></table>' });

    bm.add('button', { label: lbl(I.button,'Button'), category:'Basic Content',
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:20px;"><table cellpadding="0" cellspacing="0"><tr><td align="center" style="background-color:#4f46e5;border-radius:6px;"><a href="#" target="_blank" style="display:inline-block;padding:12px 30px;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:6px;" data-gjs-type="text">Llamada a la Acción</a></td></tr></table></td></tr></table>' });

    bm.add('divider', { label: lbl(I.divider,'Divider'), category:'Basic Content',
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:15px 20px;"><hr style="border:none;border-top:1px solid #e2e8f0;margin:0;" /></td></tr></table>' });

    bm.add('spacer', { label: lbl(I.spacer,'Spacer'), category:'Basic Content',
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:0;height:25px;line-height:25px;font-size:1px;">&nbsp;</td></tr></table>' });

    bm.add('quote', { label: lbl(I.quote,'Quote'), category:'Basic Content',
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:15px 20px;"><table width="100%" cellpadding="0" cellspacing="0" style="border-left:4px solid #4f46e5;"><tr><td data-gjs-type="text" style="padding:10px 20px;font-family:Georgia,serif;font-size:18px;font-style:italic;line-height:1.6;color:#475569;">"El mejor modo de predecir el futuro es creándolo."</td></tr></table></td></tr></table>' });

    bm.add('social', { label: lbl(I.social,'Social Icons'), category:'Basic Content',
        content:'<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:20px;"><table cellpadding="0" cellspacing="0"><tr><td style="padding:0 8px;"><a href="#" target="_blank"><img src="https://cdn-icons-png.flaticon.com/32/733/733547.png" alt="Facebook" width="32" height="32" style="display:block;" /></a></td><td style="padding:0 8px;"><a href="#" target="_blank"><img src="https://cdn-icons-png.flaticon.com/32/2111/2111463.png" alt="Instagram" width="32" height="32" style="display:block;" /></a></td><td style="padding:0 8px;"><a href="#" target="_blank"><img src="https://cdn-icons-png.flaticon.com/32/5968/5968830.png" alt="X" width="32" height="32" style="display:block;" /></a></td><td style="padding:0 8px;"><a href="#" target="_blank"><img src="https://cdn-icons-png.flaticon.com/32/3536/3536505.png" alt="LinkedIn" width="32" height="32" style="display:block;" /></a></td></tr></table></td></tr></table>' });

    // ===== 3. PREMIUM SECTIONS (Mailchimp/Canva Grade) =====
    // A. Hero Section Block
    bm.add('hero-section', { label: lbl(I.hero,'Hero Section'), category:'Premium Sections',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); border-radius: 8px; overflow: hidden; margin-bottom: 20px;"><tr><td align="center" style="padding: 50px 30px; text-align: center;"><h1 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:32px;font-weight:800;color:#ffffff;margin:0 0 12px;letter-spacing:-1px;">Descubre el Futuro Hoy</h1><p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#e2e8f0;margin:0 0 25px;max-width:480px;margin-left:auto;margin-right:auto;">Potencia tus campañas de marketing de forma simple y automatizada.</p><table cellpadding="0" cellspacing="0" style="margin: 0 auto;"><tr><td align="center" style="background-color:#fbbf24;border-radius:6px;"><a href="#" target="_blank" data-gjs-type="text" style="display:inline-block;padding:12px 28px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;color:#0f172a;text-decoration:none;border-radius:6px;">Empezar Ahora</a></td></tr></table></td></tr></table>' });

    // B. Article Card
    bm.add('article', { label: lbl(I.article,'Article Card'), category:'Premium Sections',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden; margin-bottom:20px;"><tr><td><img src="https://placehold.co/600x300/e2e8f0/64748b?text=Cabecera+Articulo" alt="Article Banner" width="100%" style="display:block;width:100%;height:auto;" /></td></tr><tr><td style="padding:24px;"><h3 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;color:#1e293b;margin:0 0 8px;font-weight:700;">Título del Artículo / Novedad</h3><p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:#475569;margin:0 0 16px;">Escribe una descripción corta o resumen interesante de tu artículo aquí para captar la atención de tus suscriptores.</p><a href="#" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#4f46e5;font-weight:700;text-decoration:none;">Leer más →</a></td></tr></table>' });

    // C. Dotted VIP Coupon Box
    bm.add('coupon-box', { label: lbl(I.coupon,'Promo Coupon'), category:'Premium Sections',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;"><tr><td style="padding:10px;"><table width="100%" cellpadding="0" cellspacing="0" style="border: 2px dashed #fbbf24; background-color: #fffbeb; border-radius: 8px; text-align: center;"><tr><td style="padding: 25px 20px;"><span data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#d97706;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:6px;">Descuento Especial Limitado</span><strong data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:26px;color:#b45309;letter-spacing:0.05em;display:block;margin-bottom:6px;">PROMO25OFF</strong><p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#b45309;margin:0;">Usa este código en tu próximo registro. Válido por 14 días.</p></td></tr></table></td></tr></table>' });

    // D. Product Grid
    bm.add('product-grid', { label: lbl(I.product,'Product Grid'), category:'Premium Sections',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;"><tr><td width="50%" valign="top" style="padding:10px;"><table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#ffffff;"><tr><td><img src="https://placehold.co/260x200/f1f5f9/475569?text=Producto+A" alt="Product" width="100%" style="display:block;width:100%;height:auto;" /></td></tr><tr><td style="padding:14px;"><p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#1e293b;margin:0 0 4px;">Nombre Producto A</p><p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;margin:0;"><span style="color:#ef4444;font-weight:bold;">$29.90</span> <span style="color:#94a3b8;text-decoration:line-through;font-size:12px;margin-left:5px;">$49.90</span></p></td></tr></table></td><td width="50%" valign="top" style="padding:10px;"><table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#ffffff;"><tr><td><img src="https://placehold.co/260x200/f1f5f9/475569?text=Producto+B" alt="Product" width="100%" style="display:block;width:100%;height:auto;" /></td></tr><tr><td style="padding:14px;"><p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:700;color:#1e293b;margin:0 0 4px;">Nombre Producto B</p><p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;margin:0;"><span style="color:#ef4444;font-weight:bold;">$39.90</span> <span style="color:#94a3b8;text-decoration:line-through;font-size:12px;margin-left:5px;">$69.90</span></p></td></tr></table></td></tr></table>' });

    // E. Stats/KPI Grid
    bm.add('stats-block', { label: lbl(I.stats,'KPI Stats Grid'), category:'Premium Sections',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;"><tr><td style="padding:10px;"><table width="100%" cellpadding="0" cellspacing="0"><tr><td width="50%" align="center" style="padding:20px 10px;background:#f8fafc;border-radius:8px 0 0 8px;border:1px solid #e2e8f0;border-right:none;"><div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:bold;color:#4f46e5;">99.8%</div><div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;margin-top:4px;">Tasa de Entrega</div></td><td width="50%" align="center" style="padding:20px 10px;background:#f8fafc;border-radius:0 8px 8px 0;border:1px solid #e2e8f0;"><div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:bold;color:#4f46e5;">+10K</div><div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;margin-top:4px;">Clientes Felices</div></td></tr></table></td></tr></table>' });

    // ===== 4. STRUCTURE CATEGORY =====
    bm.add('header-block', { label: lbl(I.header,'Brand Header'), category:'Structure',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-bottom: 1px solid #e2e8f0;"><tr><td style="padding:20px 30px;" align="center"><table width="600" cellpadding="0" cellspacing="0"><tr><td data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#1e3a8a;letter-spacing:-0.5px;">✉️ Mi Logotipo</td><td align="right" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;"><a href="#" style="color:#94a3b8;text-decoration:none;">Ver en navegador</a></td></tr></table></td></tr></table>' });

    bm.add('footer-block', { label: lbl(I.footer,'Brand Footer'), category:'Structure',
        content:'<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border-top: 1px solid #e2e8f0;"><tr><td align="center" data-gjs-type="text" style="padding:30px 20px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">© 2026 Mi Empresa. Todos los derechos reservados.<br/>Has recibido este correo porque te suscribiste a nuestro boletín mensual.<br/><a href="{{unsubscribe_url}}" style="color:#4f46e5;text-decoration:underline;font-weight:bold;">Darse de baja</a> · <a href="#" style="color:#4f46e5;text-decoration:underline;">Contacto</a></td></tr></table>' });

    // ===== 5. VIDEO BLOCK (YouTube/Vimeo modal popup parser) =====
    function parseVideoUrl(url) {
        if (!url) return null;
        const yt = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/|shorts\/))([a-zA-Z0-9_-]{11})/);
        if (yt) return { thumb: 'https://img.youtube.com/vi/' + yt[1] + '/maxresdefault.jpg', link: 'https://www.youtube.com/watch?v=' + yt[1] };
        const vm = url.match(/vimeo\.com\/(\d+)/);
        if (vm) return { thumb: 'https://vumbnail.com/' + vm[1] + '.jpg', link: 'https://vimeo.com/' + vm[1] };
        return null;
    }

    function videoHtml(thumbUrl, videoLink) {
        return '<table width="100%" cellpadding="0" cellspacing="0" data-video-url="' + videoLink + '"><tr><td align="center" style="padding:15px 20px;"><a href="' + videoLink + '" target="_blank" style="display:inline-block;text-decoration:none;max-width:600px;width:100%;position:relative;"><img src="' + thumbUrl + '" alt="Watch video" width="100%" style="display:block;border-radius:8px;max-width:600px;" /><div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:72px;height:72px;background:rgba(0,0,0,0.6);border-radius:50%;display:flex;align-items:center;justify-content:center;"><div style="width:0;height:0;border-style:solid;border-width:14px 0 14px 24px;border-color:transparent transparent transparent #fff;margin-left:4px;"></div></div></a><p style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#64748b;margin:8px 0 0;text-align:center;">▶ Click image to watch video</p></td></tr></table>';
    }

    var videoPh = '<table width="100%" cellpadding="0" cellspacing="0" class="email-video-ph"><tr><td align="center" style="padding:15px 20px;"><table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background:#0f172a;border-radius:8px;cursor:pointer;"><tr><td align="center" style="padding:50px 30px;font-family:Arial,Helvetica,sans-serif;text-align:center;"><div style="font-size:52px;margin-bottom:10px;">▶️</div><div style="color:#e2e8f0;font-size:17px;font-weight:bold;margin-bottom:8px;">Video Block</div><div style="color:#94a3b8;font-size:14px;">Click this block to add your YouTube or Vimeo URL</div></td></tr></table></td></tr></table>';

    bm.add('video', { label: lbl(I.video,'Video Player'), category:'Basic Content', content: videoPh });

    function showVideoModal(rootComp, currentUrl) {
        const modal = editor.Modal;
        modal.setTitle(currentUrl ? '🎬 Change Video' : '🎬 Add Video');
        var prefill = currentUrl ? ' value="' + currentUrl + '"' : '';
        modal.setContent('<div style="padding:10px 0;"><label style="display:block;font-family:Inter,Arial,sans-serif;font-size:14px;font-weight:600;color:#334155;margin-bottom:8px;">Paste YouTube or Vimeo URL</label><input id="video-url-input" type="text" placeholder="https://www.youtube.com/watch?v=..."' + prefill + ' style="width:100%;padding:12px 14px;border:1px solid #cbd5e1;border-radius:8px;background:#ffffff;color:#1e293b;font-size:15px;box-sizing:border-box;outline:none;" /><p id="video-url-error" style="color:#ef4444;font-size:13px;margin:6px 0 0;display:none;">Please enter a valid YouTube or Vimeo URL.</p><button id="video-url-submit" style="margin-top:16px;width:100%;padding:13px;background:#4f46e5;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;font-family:Inter,Arial,sans-serif;">' + (currentUrl ? 'Update Video' : 'Insert Video') + '</button></div>');
        modal.open();
        setTimeout(function(){ var inp = document.getElementById('video-url-input'); if(inp) { inp.focus(); inp.select(); } }, 150);
        document.getElementById('video-url-submit').onclick = function() {
            var url = document.getElementById('video-url-input').value.trim();
            var parsed = parseVideoUrl(url);
            if (!parsed) { document.getElementById('video-url-error').style.display = 'block'; return; }
            var parent = rootComp.parent();
            var idx = rootComp.index();
            rootComp.remove();
            parent.append(videoHtml(parsed.thumb, parsed.link), { at: idx });
            modal.close();
        };
    }

    editor.on('component:selected', function(model) {
        var comp = model;
        for (var i = 0; i < 8; i++) {
            if (!comp) break;
            var el = comp.getEl();
            if (el && el.classList && el.classList.contains('email-video-ph')) { showVideoModal(comp); return; }
            if (el && el.closest && el.closest('.email-video-ph')) {
                var root = comp;
                while (root.parent()) {
                    var rel = root.parent().getEl();
                    if (rel && rel.classList && rel.classList.contains('email-video-ph')) { root = root.parent(); break; }
                    if (!rel || !(rel.closest && rel.closest('.email-video-ph'))) break;
                    root = root.parent();
                }
                showVideoModal(root);
                return;
            }
            comp = comp.parent();
        }

        comp = model;
        for (var j = 0; j < 8; j++) {
            if (!comp) break;
            var el2 = comp.getEl();
            if (el2 && el2.getAttribute && el2.getAttribute('data-video-url')) { showVideoModal(comp, el2.getAttribute('data-video-url')); return; }
            if (el2 && el2.closest && el2.closest('[data-video-url]')) {
                var root2 = comp;
                while (root2.parent()) {
                    var rel2 = root2.parent().getEl();
                    if (rel2 && rel2.getAttribute && rel2.getAttribute('data-video-url')) { root2 = root2.parent(); break; }
                    if (!rel2 || !(rel2.closest && rel2.closest('[data-video-url]'))) break;
                    root2 = root2.parent();
                }
                var rootEl = root2.getEl();
                var curUrl = rootEl ? rootEl.getAttribute('data-video-url') || '' : '';
                showVideoModal(root2, curUrl);
                return;
            }
            comp = comp.parent();
        }
    });

    // ===== 6. UX BEHAVIORS & EVENT HANDLERS =====
    editor.on('load', () => {
        // Active Blocks sidebar panel by default
        const btn = editor.Panels.getButton('views', 'open-blocks');
        if (btn) btn.set('active', 1);

        // Inject responsive canvas styles
        var canvasDoc = editor.Canvas.getDocument();
        if (canvasDoc) {
            var style = canvasDoc.createElement('style');
            style.innerHTML = 'img { max-width: 100% !important; height: auto !important; } td img { max-width: 100% !important; height: auto !important; }';
            canvasDoc.head.appendChild(style);
        }

        // Restrict style manager font weights/families to standard web safe
        const styleManager = editor.StyleManager;
        const fontProperty = styleManager.getProperty('typography', 'font-family');
        if (fontProperty) {
            const webSafeFonts = [
                { value: 'Arial, Helvetica, sans-serif', name: 'Arial' },
                { value: 'Georgia, serif', name: 'Georgia' },
                { value: '"Times New Roman", Times, serif', name: 'Times New Roman' },
                { value: '"Trebuchet MS", Helvetica, sans-serif', name: 'Trebuchet MS' },
                { value: 'Verdana, Geneva, sans-serif', name: 'Verdana' },
                { value: '"Courier New", Courier, monospace', name: 'Courier New' },
                { value: 'Tahoma, Geneva, sans-serif', name: 'Tahoma' }
            ];
            fontProperty.set('options', webSafeFonts);
            fontProperty.set('list', webSafeFonts);
        }
    });

    // Auto-open style manager when selecting non-video components
    editor.on('component:selected', function(comp) {
        var el = comp.getEl();
        if (el && ((el.closest && el.closest('.email-video-ph')) || (el.closest && el.closest('[data-video-url]')))) return;
        var smBtn = editor.Panels.getButton('views', 'open-sm');
        if (smBtn && !smBtn.get('active')) smBtn.set('active', 1);
    });

    // Form submit handler
    document.getElementById(formId).addEventListener('submit', function(e) {
        const inlinedHtml = editor.runCommand('gjs-get-inlined-html');
        document.getElementById(hiddenFieldId).value = inlinedHtml;
    });

    // Export editor global context to window so custom controls can access it
    window.editor = editor;

    return editor;
}

// ===== 7. TOPBAR ACTION UTILITIES =====
function setPreviewDevice(deviceId) {
    if (window.editor) {
        window.editor.setDevice(deviceId);
        
        // Update active class on viewport buttons
        document.querySelectorAll('.viewport-btn').forEach(btn => {
            btn.classList.remove('btn-active');
        });
        const activeBtn = document.getElementById('device-' + deviceId);
        if (activeBtn) activeBtn.classList.add('btn-active');
    }
}

function builderUndo() {
    if (window.editor) window.editor.UndoManager.undo();
}

function builderRedo() {
    if (window.editor) window.editor.UndoManager.redo();
}

function clearBuilderCanvas() {
    if (window.editor && confirm('¿Estás seguro de que deseas borrar todo el lienzo del diseño?')) {
        window.editor.setComponents('');
    }
}

function insertPersonalizationTag(tag) {
    if (!window.editor) return;
    
    // 1. Try to inject directly at current cursor selection inside iframe
    try {
        const win = window.editor.Canvas.getWindow();
        const doc = win.document;
        const sel = win.getSelection();
        
        if (sel && sel.rangeCount > 0) {
            const range = sel.getRangeAt(0);
            range.deleteContents();
            const textNode = doc.createTextNode(tag);
            range.insertNode(textNode);
            range.collapse(false);
            return;
        }
    } catch (e) {
        console.warn("Cursor injection failed, using fallback.", e);
    }
    
    // 2. Fallback: Append to currently selected text component
    const selected = window.editor.getSelected();
    if (selected && selected.get('type') === 'text') {
        const currentVal = selected.get('content') || '';
        selected.set('content', currentVal + ' ' + tag);
    } else {
        alert('Por favor haz doble clic en un bloque de texto para colocar tu cursor e insertar la etiqueta.');
    }
}
