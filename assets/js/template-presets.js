/**
 * Template Presets — Pre-designed email templates
 * Each preset is a full email HTML layout using the hero images
 */
var EMAIL_PRESETS = {

    welcome: {
        name: 'Welcome Email',
        subject: 'Welcome to {{company_name}}!',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            // Header
            '<tr><td style="background:#0f172a;padding:20px 30px;"><table width="100%" cellpadding="0" cellspacing="0"><tr>' +
            '<td data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#fff;">✉️ Your Brand</td>' +
            '<td align="right" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;">View in browser</td>' +
            '</tr></table></td></tr>' +
            // Hero
            '<tr><td><img src="assets/images/templates/tpl-welcome-hero.jpeg" alt="Welcome" width="600" style="display:block;width:100%;max-width:600px;" /></td></tr>' +
            // Body
            '<tr><td style="background:#ffffff;padding:40px 30px;">' +
            '<h1 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;color:#1e293b;margin:0 0 16px;">Welcome aboard, {{first_name}}! 🎉</h1>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.7;color:#475569;margin:0 0 24px;">We\'re thrilled to have you join our community. You\'re now part of a growing network of professionals who stay ahead of the curve.</p>' +
            '<table cellpadding="0" cellspacing="0" style="margin:0 0 24px;"><tr><td style="background:#4f46e5;border-radius:8px;">' +
            '<a href="#" data-gjs-type="text" style="display:inline-block;padding:16px 40px;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#fff;text-decoration:none;">Get Started</a>' +
            '</td></tr></table>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#94a3b8;margin:0;">If you have any questions, simply reply to this email — we\'re always happy to help.</p>' +
            '</td></tr>' +
            // Social
            '<tr><td align="center" style="background:#ffffff;padding:0 30px 30px;"><table cellpadding="0" cellspacing="0"><tr>' +
            '<td style="padding:0 6px;"><a href="#"><img src="https://cdn-icons-png.flaticon.com/32/733/733547.png" alt="Facebook" width="28" height="28" style="display:block;" /></a></td>' +
            '<td style="padding:0 6px;"><a href="#"><img src="https://cdn-icons-png.flaticon.com/32/2111/2111463.png" alt="Instagram" width="28" height="28" style="display:block;" /></a></td>' +
            '<td style="padding:0 6px;"><a href="#"><img src="https://cdn-icons-png.flaticon.com/32/5968/5968830.png" alt="X" width="28" height="28" style="display:block;" /></a></td>' +
            '<td style="padding:0 6px;"><a href="#"><img src="https://cdn-icons-png.flaticon.com/32/3536/3536505.png" alt="LinkedIn" width="28" height="28" style="display:block;" /></a></td>' +
            '</tr></table></td></tr>' +
            // Footer
            '<tr><td align="center" data-gjs-type="text" style="background:#f1f5f9;padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">' +
            '© 2026 Your Company · All rights reserved<br/><a href="{{unsubscribe_link}}" style="color:#4f46e5;">Unsubscribe</a> · <a href="#" style="color:#4f46e5;">Preferences</a></td></tr>' +
            '</table></td></tr></table>'
    },

    newsletter: {
        name: 'Newsletter',
        subject: 'This Week\'s Top Stories',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            '<tr><td style="background:#0f172a;padding:20px 30px;"><table width="100%" cellpadding="0" cellspacing="0"><tr>' +
            '<td data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#fff;">📰 Weekly Digest</td>' +
            '<td align="right" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;">Issue #42</td>' +
            '</tr></table></td></tr>' +
            '<tr><td><img src="assets/images/templates/tpl-newsletter-hero.jpeg" alt="Newsletter" width="600" style="display:block;width:100%;max-width:600px;" /></td></tr>' +
            '<tr><td style="background:#ffffff;padding:30px;">' +
            '<h2 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:24px;color:#1e293b;margin:0 0 8px;">This Week\'s Highlights</h2>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#64748b;margin:0 0 24px;">Curated insights and updates you won\'t want to miss.</p>' +
            '<table width="100%" cellpadding="0" cellspacing="0"><tr><td style="padding:0 0 20px;border-bottom:1px solid #e2e8f0;">' +
            '<h3 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:18px;color:#1e293b;margin:0 0 6px;">📌 Featured Article Title</h3>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:#475569;margin:0 0 10px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>' +
            '<a href="#" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#4f46e5;font-weight:600;text-decoration:none;">Read more →</a>' +
            '</td></tr></table>' +
            '<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;"><tr>' +
            '<td width="50%" valign="top" style="padding-right:10px;">' +
            '<h4 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:16px;color:#1e293b;margin:0 0 6px;">🔹 Story One</h4>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.5;color:#475569;margin:0 0 8px;">Brief summary of the first story goes here with key takeaways.</p>' +
            '<a href="#" style="font-family:Arial,sans-serif;font-size:13px;color:#4f46e5;text-decoration:none;">Read →</a>' +
            '</td>' +
            '<td width="50%" valign="top" style="padding-left:10px;">' +
            '<h4 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:16px;color:#1e293b;margin:0 0 6px;">🔹 Story Two</h4>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.5;color:#475569;margin:0 0 8px;">Brief summary of the second story goes here with key insights.</p>' +
            '<a href="#" style="font-family:Arial,sans-serif;font-size:13px;color:#4f46e5;text-decoration:none;">Read →</a>' +
            '</td></tr></table>' +
            '</td></tr>' +
            '<tr><td align="center" data-gjs-type="text" style="background:#f1f5f9;padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">' +
            '© 2026 Your Company<br/><a href="{{unsubscribe_link}}" style="color:#4f46e5;">Unsubscribe</a></td></tr>' +
            '</table></td></tr></table>'
    },

    promo: {
        name: 'Product Launch',
        subject: '🚀 Introducing Something Amazing',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#0f172a;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            '<tr><td style="padding:20px 30px;"><table width="100%" cellpadding="0" cellspacing="0"><tr>' +
            '<td data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#fff;">🚀 Your Brand</td>' +
            '</tr></table></td></tr>' +
            '<tr><td><img src="assets/images/templates/tpl-promo-hero.jpeg" alt="Launch" width="600" style="display:block;width:100%;max-width:600px;border-radius:8px 8px 0 0;" /></td></tr>' +
            '<tr><td style="background:#1e293b;padding:40px 30px;text-align:center;">' +
            '<h1 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:32px;color:#fff;margin:0 0 12px;">The Future is Here</h1>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:18px;color:#94a3b8;margin:0 0 30px;line-height:1.6;">Discover our latest innovation that will transform the way you work.</p>' +
            '<table cellpadding="0" cellspacing="0" style="margin:0 auto 16px;"><tr><td style="background-color:#6366f1;border-radius:8px;">' +
            '<a href="#" data-gjs-type="text" style="display:inline-block;padding:18px 48px;font-family:Arial,Helvetica,sans-serif;font-size:18px;font-weight:bold;color:#fff;text-decoration:none;">Explore Now</a>' +
            '</td></tr></table>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#64748b;margin:0;">Limited availability · Be among the first</p>' +
            '</td></tr>' +
            '<tr><td align="center" data-gjs-type="text" style="padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#475569;line-height:1.6;">' +
            '© 2026 Your Company<br/><a href="{{unsubscribe_link}}" style="color:#818cf8;">Unsubscribe</a></td></tr>' +
            '</table></td></tr></table>'
    },

    event: {
        name: 'Event Invitation',
        subject: 'You\'re Invited! 🎉',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#0f172a;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            '<tr><td><img src="assets/images/templates/tpl-event-hero.jpeg" alt="Event" width="600" style="display:block;width:100%;max-width:600px;" /></td></tr>' +
            '<tr><td style="background:#1e293b;padding:40px 30px;text-align:center;">' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#818cf8;text-transform:uppercase;letter-spacing:2px;margin:0 0 12px;font-weight:600;">You\'re Invited</p>' +
            '<h1 data-gjs-type="text" style="font-family:Georgia,serif;font-size:34px;color:#fff;margin:0 0 16px;font-weight:normal;">Annual Gala 2026</h1>' +
            '<hr style="border:none;border-top:1px solid #334155;margin:0 auto 20px;width:60px;" />' +
            '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;"><tr>' +
            '<td width="33%" align="center" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;color:#cbd5e1;font-size:14px;line-height:1.6;"><strong style="color:#fff;font-size:16px;">📅 Date</strong><br/>June 15, 2026</td>' +
            '<td width="33%" align="center" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;color:#cbd5e1;font-size:14px;line-height:1.6;"><strong style="color:#fff;font-size:16px;">⏰ Time</strong><br/>7:00 PM</td>' +
            '<td width="33%" align="center" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;color:#cbd5e1;font-size:14px;line-height:1.6;"><strong style="color:#fff;font-size:16px;">📍 Venue</strong><br/>Grand Ballroom</td>' +
            '</tr></table>' +
            '<table cellpadding="0" cellspacing="0" style="margin:0 auto;"><tr><td style="background:#4f46e5;border-radius:8px;">' +
            '<a href="#" data-gjs-type="text" style="display:inline-block;padding:16px 48px;font-family:Arial,Helvetica,sans-serif;font-size:16px;font-weight:bold;color:#fff;text-decoration:none;">RSVP Now</a>' +
            '</td></tr></table>' +
            '</td></tr>' +
            '<tr><td align="center" data-gjs-type="text" style="padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#475569;line-height:1.6;">' +
            '© 2026 Your Company<br/><a href="{{unsubscribe_link}}" style="color:#818cf8;">Unsubscribe</a></td></tr>' +
            '</table></td></tr></table>'
    },

    ecommerce: {
        name: 'E-commerce Sale',
        subject: '🛍️ Big Sale — Up to 50% Off!',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            '<tr><td style="background:#0f172a;padding:16px 30px;" align="center">' +
            '<span data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#fbbf24;font-weight:600;letter-spacing:1px;">⚡ LIMITED TIME OFFER ⚡</span></td></tr>' +
            '<tr><td><img src="assets/images/templates/tpl-ecommerce-hero.jpeg" alt="Sale" width="600" style="display:block;width:100%;max-width:600px;" /></td></tr>' +
            '<tr><td style="background:#ffffff;padding:30px;text-align:center;">' +
            '<h1 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:36px;color:#1e293b;margin:0 0 8px;">UP TO <span style="color:#ef4444;">50% OFF</span></h1>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:16px;color:#475569;margin:0 0 24px;">Don\'t miss our biggest sale of the season. Shop now before items sell out!</p>' +
            '<table cellpadding="0" cellspacing="0" style="margin:0 auto 30px;"><tr><td style="background:#ef4444;border-radius:8px;">' +
            '<a href="#" data-gjs-type="text" style="display:inline-block;padding:16px 48px;font-family:Arial,Helvetica,sans-serif;font-size:18px;font-weight:bold;color:#fff;text-decoration:none;">Shop the Sale</a>' +
            '</td></tr></table>' +
            '</td></tr>' +
            // Product grid
            '<tr><td style="background:#ffffff;padding:0 30px 30px;"><table width="100%" cellpadding="0" cellspacing="0"><tr>' +
            '<td width="50%" valign="top" style="padding:10px;">' +
            '<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;"><tr><td>' +
            '<img src="https://placehold.co/260x200/f1f5f9/475569?text=Product+1" alt="Product" width="100%" style="display:block;" /></td></tr>' +
            '<tr><td style="padding:12px;">' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:600;color:#1e293b;margin:0 0 4px;">Product Name</p>' +
            '<p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;margin:0;"><span style="color:#ef4444;font-weight:bold;">$29.99</span> <span style="color:#94a3b8;text-decoration:line-through;font-size:12px;">$59.99</span></p>' +
            '</td></tr></table></td>' +
            '<td width="50%" valign="top" style="padding:10px;">' +
            '<table width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;"><tr><td>' +
            '<img src="https://placehold.co/260x200/f1f5f9/475569?text=Product+2" alt="Product" width="100%" style="display:block;" /></td></tr>' +
            '<tr><td style="padding:12px;">' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:14px;font-weight:600;color:#1e293b;margin:0 0 4px;">Product Name</p>' +
            '<p style="font-family:Arial,Helvetica,sans-serif;font-size:14px;margin:0;"><span style="color:#ef4444;font-weight:bold;">$39.99</span> <span style="color:#94a3b8;text-decoration:line-through;font-size:12px;">$79.99</span></p>' +
            '</td></tr></table></td>' +
            '</tr></table></td></tr>' +
            '<tr><td align="center" data-gjs-type="text" style="background:#f1f5f9;padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">' +
            '© 2026 Your Company<br/><a href="{{unsubscribe_link}}" style="color:#4f46e5;">Unsubscribe</a></td></tr>' +
            '</table></td></tr></table>'
    },

    corporate: {
        name: 'Corporate Update',
        subject: 'Q2 2026 Company Update',
        html: '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;">' +
            '<tr><td align="center" style="padding:0;">' +
            '<table width="600" cellpadding="0" cellspacing="0" style="margin:0 auto;">' +
            '<tr><td style="background:#0f172a;padding:20px 30px;"><table width="100%" cellpadding="0" cellspacing="0"><tr>' +
            '<td data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:20px;font-weight:bold;color:#fff;">🏢 Your Company</td>' +
            '<td align="right" data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#94a3b8;">Quarterly Report</td>' +
            '</tr></table></td></tr>' +
            '<tr><td><img src="assets/images/templates/tpl-corporate-hero.jpeg" alt="Corporate" width="600" style="display:block;width:100%;max-width:600px;" /></td></tr>' +
            '<tr><td style="background:#ffffff;padding:40px 30px;">' +
            '<h2 data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:24px;color:#1e293b;margin:0 0 16px;">A Message from Our CEO</h2>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.7;color:#475569;margin:0 0 20px;">Dear {{first_name}},<br/><br/>I\'m pleased to share our progress this quarter. Our team has achieved remarkable milestones across all departments, and I\'m excited about the road ahead.</p>' +
            // KPI boxes
            '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;"><tr>' +
            '<td width="33%" align="center" style="padding:16px;background:#f8fafc;border-radius:8px 0 0 8px;border:1px solid #e2e8f0;">' +
            '<div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:bold;color:#4f46e5;">42%</div>' +
            '<div style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;">Revenue Growth</div></td>' +
            '<td width="33%" align="center" style="padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-left:none;border-right:none;">' +
            '<div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:bold;color:#4f46e5;">1.2K</div>' +
            '<div style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;">New Customers</div></td>' +
            '<td width="33%" align="center" style="padding:16px;background:#f8fafc;border-radius:0 8px 8px 0;border:1px solid #e2e8f0;">' +
            '<div data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:28px;font-weight:bold;color:#4f46e5;">98%</div>' +
            '<div style="font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;">Satisfaction</div></td>' +
            '</tr></table>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.7;color:#475569;margin:0 0 8px;">We look forward to continuing this momentum. Thank you for your continued trust and partnership.</p>' +
            '<p data-gjs-type="text" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#475569;margin:0;"><strong>John Smith</strong><br/><em style="color:#64748b;">Chief Executive Officer</em></p>' +
            '</td></tr>' +
            '<tr><td align="center" data-gjs-type="text" style="background:#f1f5f9;padding:24px 30px;font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#64748b;line-height:1.6;">' +
            '© 2026 Your Company · All rights reserved<br/><a href="{{unsubscribe_link}}" style="color:#4f46e5;">Unsubscribe</a></td></tr>' +
            '</table></td></tr></table>'
    }
};
