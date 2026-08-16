        <header style="margin-bottom: 30px;">
            <a href="index.php?route=campaigns" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-arrow-left"></i> Back to Campaigns</a>
            <h1 style="margin-top: 15px; display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-rocket" style="color: var(--primary);"></i> Launch Campaign
            </h1>
        </header>

        <div class="card" style="max-width: 600px; margin: 0 auto; padding: 40px; text-align: center;">
            <h2 style="color: var(--text-dark); margin-top: 0;">Ready to Send?</h2>
            <p style="color: var(--text-gray);">You are about to queue the campaign: <br><strong style="font-size: 20px; color: var(--primary); display: block; margin-top: 10px;"><?php echo htmlspecialchars($campaign['name']); ?></strong></p>
            
            <div style="background: #f8fafc; border: 1px solid var(--border-color); padding: 20px; border-radius: 8px; margin: 24px 0; display: flex; justify-content: space-around; align-items: center; gap: 15px;">
                <div>
                    <span style="display:block; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Target List</span>
                    <strong style="font-size: 16px; color: var(--text-dark); mt-1"><?php echo htmlspecialchars($list_name); ?></strong>
                    <?php if (!empty($segment_name)): ?>
                        <div style="margin-top: 5px; font-size: 12px; color: #0369a1; background: #e0f2fe; padding: 2px 8px; border-radius: 12px; display: inline-block; font-weight: bold;">
                            <i class="fas fa-filter"></i> <?php echo htmlspecialchars($segment_name); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div>
                    <span style="display:block; font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Recipients</span>
                    <strong style="font-size: 16px; color: var(--primary); mt-1"><i class="fas fa-users"></i> <?php echo $recipient_count; ?></strong>
                </div>
            </div>

            <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 16px; color: #1e3a8a; font-size: 13px; border-radius: 8px; text-align: left; margin-bottom: 24px;">
                <i class="fas fa-info-circle" style="margin-right: 5px;"></i> <strong>Asynchronous Sending:</strong> Emails will be queued and sent securely in the background by the cron worker. You can safely leave this page after queuing.
            </div>

            <form method="POST" style="margin-top: 30px;">
                <!-- Scheduling Option -->
                <div style="text-align: left; margin-bottom: 24px; border-top: 1px solid var(--border-color); padding-top: 24px;">
                    <label style="font-weight: 600; color: var(--text-dark); margin-bottom: 8px; display: block;">Schedule Delivery (Optional)</label>
                    <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 12px; margin-top: 0;">Leave empty to start sending immediately.</p>
                    <input type="datetime-local" name="scheduled_for" class="form-control" style="width: 100%; border: 1px solid var(--border-color); padding: 12px; border-radius: 8px; font-family: inherit;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 16px; font-size: 16px; font-weight: 600;" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Queuing...'; this.style.opacity='0.8';">
                    <i class="fas fa-paper-plane"></i> CONFIRM & QUEUE CAMPAIGN
                </button>
            </form>
        </div>
