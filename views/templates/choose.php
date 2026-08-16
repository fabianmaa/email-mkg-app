<script src="assets/js/template-presets.js"></script>

<style>
    .choose-header { text-align: center; margin-bottom: 40px; }
    .choose-header h1 { font-size: 32px; margin-bottom: 8px; }
    .choose-header p { color: var(--text-muted); font-size: 16px; margin: 0; }

    .preset-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 24px;
    }

    .preset-card {
        background: #fff;
        border: 2px solid var(--border-color);
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .preset-card:hover {
        border-color: var(--primary);
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
    }

    .preset-thumb {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
        border-bottom: 1px solid var(--border-color);
    }

    .preset-blank-thumb {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-bottom: 1px solid var(--border-color);
    }
    .preset-blank-thumb i {
        font-size: 48px;
        color: #94a3b8;
    }

    .preset-info {
        padding: 16px 18px;
    }
    .preset-info h3 {
        font-size: 16px;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0 0 4px;
    }
    .preset-info p {
        font-size: 13px;
        color: var(--text-muted);
        margin: 0;
    }

    .preset-overlay {
        position: absolute;
        inset: 0;
        background: rgba(79, 70, 229, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.25s ease;
        border-radius: 12px;
    }
    .preset-card:hover .preset-overlay {
        opacity: 1;
    }
    .preset-overlay span {
        background: #fff;
        color: var(--primary);
        padding: 12px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
</style>

<div class="choose-header">
    <h1><i class="fas fa-magic" style="color: var(--primary);"></i> Choose Your Starting Point</h1>
    <p>Pick a pre-designed template or start from scratch</p>
</div>

<div class="preset-grid">
    <!-- Blank -->
    <a href="index.php?route=templates/create" class="preset-card" style="text-decoration:none;color:inherit;">
        <div class="preset-blank-thumb">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div class="preset-info">
            <h3>Blank Template</h3>
            <p>Start with a clean canvas</p>
        </div>
        <div class="preset-overlay"><span>Start Blank</span></div>
    </a>

    <!-- Welcome -->
    <a href="index.php?route=templates/create&preset=welcome" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-welcome-hero.jpeg" alt="Welcome" class="preset-thumb" />
        <div class="preset-info">
            <h3>Welcome Email</h3>
            <p>Onboarding & first impression</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>

    <!-- Newsletter -->
    <a href="index.php?route=templates/create&preset=newsletter" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-newsletter-hero.jpeg" alt="Newsletter" class="preset-thumb" />
        <div class="preset-info">
            <h3>Newsletter</h3>
            <p>Blog digest & weekly updates</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>

    <!-- Promotion -->
    <a href="index.php?route=templates/create&preset=promo" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-promo-hero.jpeg" alt="Promotion" class="preset-thumb" />
        <div class="preset-info">
            <h3>Product Launch</h3>
            <p>Bold announcements & promos</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>

    <!-- Event -->
    <a href="index.php?route=templates/create&preset=event" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-event-hero.jpeg" alt="Event" class="preset-thumb" />
        <div class="preset-info">
            <h3>Event Invitation</h3>
            <p>Elegant RSVP & event details</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>

    <!-- E-commerce -->
    <a href="index.php?route=templates/create&preset=ecommerce" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-ecommerce-hero.jpeg" alt="E-commerce" class="preset-thumb" />
        <div class="preset-info">
            <h3>E-commerce Sale</h3>
            <p>Product showcase & discounts</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>

    <!-- Corporate -->
    <a href="index.php?route=templates/create&preset=corporate" class="preset-card" style="text-decoration:none;color:inherit;">
        <img src="assets/images/templates/tpl-corporate-hero.jpeg" alt="Corporate" class="preset-thumb" />
        <div class="preset-info">
            <h3>Corporate Update</h3>
            <p>Professional reports & KPIs</p>
        </div>
        <div class="preset-overlay"><span>Use Template</span></div>
    </a>
</div>
