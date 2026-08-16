        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1><i class="fas fa-bullhorn"></i> Email Campaigns</h1>
            <div>
                <a href="index.php?route=campaigns" class="btn" style="background: #e2e8f0; color: #4a5568; margin-right: 10px;"><i class="fas fa-sync-alt"></i> Refresh Stats</a>
                <a href="index.php?route=campaigns/create" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Execute Campaign</a>
            </div>
        </header>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Campaign Name</th>
                        <th>Target List</th>
                        <th>Status</th>
                        <th>Send Schedule</th>
                        <th>Engagement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($campaigns)): ?>
                    <tr><td colspan="6" style="text-align: center; color: #999;">No campaigns created yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($campaigns as $c): ?>
                        <tr>
                            <td>
                                <strong style="color: var(--primary);"><?php echo htmlspecialchars($c['name']); ?></strong><br>
                                <small style="color: var(--text-muted);"><i class="fas fa-file-alt"></i> <?php echo htmlspecialchars($c['template_name']); ?></small>
                            </td>
                            <td><span class="status-pill" style="background: #e2e8f0; color: #475569;"><i class="fas fa-list-ul"></i> <?php echo htmlspecialchars($c['list_name']); ?></span></td>
                            <td>
                                <span class="status-pill status-<?php echo $c['status']; ?>"><?php echo $c['status']; ?></span>
                                <?php if (in_array($c['status'], ['queued', 'sending', 'sent']) && isset($c['queue_progress'])): ?>
                                    <?php 
                                        $total = $c['queue_progress']['total'] ?: 1;
                                        $processed = ($c['queue_progress']['sent'] + $c['queue_progress']['failed']) ?: 0;
                                        $percent = round(($processed / $total) * 100);
                                        if ($c['status'] === 'sent') $percent = 100;
                                    ?>
                                    <div class="progress-container" title="<?php echo $processed; ?> / <?php echo $total; ?> processed">
                                        <div class="progress-bar" style="width: <?php echo $percent; ?>%;"></div>
                                    </div>
                                    <small style="font-size: 10px; color: var(--text-muted); font-weight: 500;"><?php echo $percent; ?>% processed</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['scheduled_for']): ?>
                                    <div style="font-size: 12px; color: #854d0e; background: #fef9c3; padding: 4px 8px; border-radius: 4px; display: inline-block;">
                                        <i class="fas fa-clock"></i> <strong>Scheduled:</strong><br>
                                        <?php echo date('M d, Y H:i', strtotime($c['scheduled_for'])); ?>
                                    </div>
                                <?php elseif ($c['sent_at']): ?>
                                    <div style="font-size: 12px; color: var(--text-gray);">
                                        <i class="fas fa-check"></i> Sent:<br>
                                        <?php echo date('M d, Y H:i', strtotime($c['sent_at'])); ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--border-color);">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['stats']['sent'] > 0): ?>
                                    <div style="font-size: 13px;">
                                        <span title="Opens"><i class="fas fa-envelope-open-text" style="color: #48bb78;"></i> <strong><?php echo $c['stats']['open_rate']; ?>%</strong></span><br>
                                        <span title="Clicks"><i class="fas fa-mouse-pointer" style="color: #4299e1;"></i> <strong><?php echo $c['stats']['click_rate']; ?>%</strong></span>
                                    </div>
                                    <?php if (in_array($c['status'], ['queued', 'sending'])): ?>
                                        <div style="color: var(--primary); font-size: 10px; margin-top: 5px;"><i class="fas fa-spinner fa-spin"></i> Live stats...</div>
                                    <?php endif; ?>
                                <?php elseif (in_array($c['status'], ['queued', 'sending'])): ?>
                                    <span style="color: var(--primary); font-size: 12px;"><i class="fas fa-spinner fa-spin"></i> Processing...</span>
                                <?php else: ?>
                                    <span style="color: #ccc;">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($c['status'] === 'draft'): ?>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="index.php?route=campaigns/send&id=<?php echo $c['id']; ?>" class="btn btn-primary" style="padding: 6px 10px; font-size: 12px;"><i class="fas fa-rocket"></i> Launch</a>
                                        <a href="index.php?route=campaigns/edit&id=<?php echo $c['id']; ?>" class="btn btn-outline" style="padding: 6px 10px; font-size: 12px;" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="index.php?route=campaigns/delete&id=<?php echo $c['id']; ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" title="Delete" onclick="return confirm('Are you sure you want to permanently delete this campaign?');"><i class="fas fa-trash"></i></a>
                                    </div>
                                <?php elseif ($c['status'] === 'queued'): ?>
                                    <div style="display: flex; gap: 8px;">
                                        <span class="btn" style="background: #f1f5f9; color: #475569; padding: 6px 10px; font-size: 12px; cursor: default;"><i class="fas fa-hourglass-half"></i> Waiting...</span>
                                        <a href="index.php?route=campaigns/cancel&id=<?php echo $c['id']; ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" title="Cancel Campaign" onclick="return confirm('Cancel this campaign and revert to draft? No further emails will be sent.');"><i class="fas fa-times-circle"></i> Abort</a>
                                    </div>
                                <?php elseif ($c['status'] === 'sending'): ?>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <span style="color: #0284c7; font-weight: 500; font-size: 13px;"><i class="fas fa-spinner fa-spin"></i> Sending...</span>
                                        <a href="index.php?route=campaigns/report&id=<?php echo $c['id']; ?>" class="btn btn-outline" style="padding: 6px 10px; font-size: 12px;" title="Report"><i class="fas fa-chart-bar"></i> Report</a>
                                    </div>
                                <?php else: ?>
                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        <span style="color: var(--text-muted); font-size: 13px; margin-right: 5px;"><i class="fas fa-check-double"></i> Finished</span>
                                        <a href="index.php?route=campaigns/report&id=<?php echo $c['id']; ?>" class="btn btn-outline" style="padding: 6px 10px; font-size: 12px;" title="Report"><i class="fas fa-chart-bar"></i> Report</a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <script>
            // Auto-refresh the page every 10 seconds if a campaign is processing
            const processingCampaigns = document.querySelectorAll('.status-queued, .status-sending');
            if (processingCampaigns.length > 0) {
                console.log('Campaign processing detected. Auto-refreshing in 10s...');
                setTimeout(() => {
                    window.location.reload();
                }, 10000);
            }
        </script>
