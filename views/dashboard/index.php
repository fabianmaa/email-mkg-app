        <h1><?php echo $page_title; ?></h1>
        
        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-users"></i> Total Contacts</h3>
                <div class="value"><?php echo $contacts_count; ?></div>
            </div>
            <div class="card">
                <h3><i class="fas fa-bullhorn"></i> Sent Campaigns</h3>
                <div class="value"><?php echo $campaigns_count; ?></div>
            </div>
        </div>

        <section style="margin-top: 40px;">
            <h2>Recent Activity</h2>
            <div class="card">
                <div class="activity-list">
                    <?php if (empty($recent_activity)): ?>
                        <p style="color: #999;">No activity recorded yet.</p>
                    <?php else: ?>
                        <?php foreach (array_slice($recent_activity, 0, 5) as $act): ?>
                            <div style="border-bottom: 1px solid #eee; padding: 15px 0; display: flex; align-items: center;">
                                <span style="background: <?php echo $act['type'] === 'contact' ? '#e1f5fe' : '#fff9c4'; ?>; padding: 4px 8px; border-radius: 4px; font-size: 11px; margin-right: 15px; text-transform: uppercase; color: #333; font-weight: bold;">
                                    <?php echo $act['type']; ?>
                                </span>
                                <div style="flex: 1;">
                                    <strong style="font-size: 14px;"><?php echo htmlspecialchars($act['name']); ?></strong>
                                    <span style="font-size: 13px; color: #666;"> - New <?php echo $act['type']; ?> recorded</span>
                                </div>
                                <span style="color: #999; font-size: 12px;"><?php echo date('M d, H:i', strtotime($act['created_at'])); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </section>
