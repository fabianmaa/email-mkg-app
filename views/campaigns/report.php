<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h1 style="margin: 0;"><i class="fas fa-chart-pie"></i> Campaign Report</h1>
        <p style="margin: 5px 0 0 0; color: var(--text-muted);">
            <strong>Campaign:</strong> <?php echo htmlspecialchars($campaign['name']); ?> | 
            <strong>Target List:</strong> <?php echo htmlspecialchars($list_name); ?>
        </p>
    </div>
    <a href="index.php?route=campaigns" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Campaigns</a>
</div>

<!-- Key Performance Indicators (KPIs) -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 35px;">
    
    <div class="card" style="margin: 0; padding: 20px; display: flex; align-items: center; gap: 15px; border-left: 5px solid #4a5568;">
        <div style="background: #edf2f7; color: #4a5568; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fas fa-paper-plane"></i>
        </div>
        <div>
            <small style="color: var(--text-muted); font-size: 12px; font-weight: bold; text-transform: uppercase;">Total Sent</small>
            <h2 style="margin: 5px 0 0 0; font-size: 28px;"><?php echo $stats['sent']; ?></h2>
        </div>
    </div>

    <div class="card" style="margin: 0; padding: 20px; display: flex; align-items: center; gap: 15px; border-left: 5px solid #48bb78;">
        <div style="background: #e6fffa; color: #38b2ac; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fas fa-envelope-open-text"></i>
        </div>
        <div>
            <small style="color: var(--text-muted); font-size: 12px; font-weight: bold; text-transform: uppercase;">Open Rate</small>
            <h2 style="margin: 5px 0 0 0; font-size: 28px;"><?php echo $stats['open_rate']; ?>% <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">(<?php echo $stats['opened']; ?>)</span></h2>
        </div>
    </div>

    <div class="card" style="margin: 0; padding: 20px; display: flex; align-items: center; gap: 15px; border-left: 5px solid #4299e1;">
        <div style="background: #ebf8ff; color: #3182ce; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fas fa-mouse-pointer"></i>
        </div>
        <div>
            <small style="color: var(--text-muted); font-size: 12px; font-weight: bold; text-transform: uppercase;">Click Rate</small>
            <h2 style="margin: 5px 0 0 0; font-size: 28px;"><?php echo $stats['click_rate']; ?>% <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">(<?php echo $stats['clicked']; ?>)</span></h2>
        </div>
    </div>

    <div class="card" style="margin: 0; padding: 20px; display: flex; align-items: center; gap: 15px; border-left: 5px solid #e53e3e;">
        <div style="background: #fff5f5; color: #e53e3e; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fas fa-user-minus"></i>
        </div>
        <div>
            <small style="color: var(--text-muted); font-size: 12px; font-weight: bold; text-transform: uppercase;">Unsubscribes</small>
            <h2 style="margin: 5px 0 0 0; font-size: 28px;"><?php echo $stats['unsubscribe_rate']; ?>% <span style="font-size: 14px; font-weight: normal; color: var(--text-muted);">(<?php echo $stats['unsubscribed']; ?>)</span></h2>
        </div>
    </div>

</div>

<!-- Visual Charts -->
<div style="display: flex; gap: 20px; margin-bottom: 40px;">
    
    <div class="card" style="flex: 1; margin: 0; padding: 25px; display: flex; flex-direction: column; align-items: center;">
        <h3 style="margin-top: 0; margin-bottom: 20px; align-self: flex-start;"><i class="fas fa-eye" style="color: #48bb78;"></i> Open Performance</h3>
        <div style="width: 250px; height: 250px;">
            <canvas id="opensChart"></canvas>
        </div>
    </div>

    <div class="card" style="flex: 1; margin: 0; padding: 25px; display: flex; flex-direction: column; align-items: center;">
        <h3 style="margin-top: 0; margin-bottom: 20px; align-self: flex-start;"><i class="fas fa-link" style="color: #4299e1;"></i> Click Performance</h3>
        <div style="width: 250px; height: 250px;">
            <canvas id="clicksChart"></canvas>
        </div>
    </div>

</div>

<!-- Interactive Tabs -->
<div style="margin-bottom: 30px;">
    <div style="display: flex; border-bottom: 2px solid #e2e8f0; gap: 20px; margin-bottom: 25px;">
        <button onclick="switchTab('overview-tab', this)" class="tab-btn active-tab" style="padding: 10px 15px; border: none; background: none; font-size: 16px; font-weight: 600; cursor: pointer; color: var(--text-muted); border-bottom: 3px solid transparent; transition: all 0.2s;">
            <i class="fas fa-align-left"></i> Links & Overview
        </button>
        <button onclick="switchTab('recipients-tab', this)" class="tab-btn" style="padding: 10px 15px; border: none; background: none; font-size: 16px; font-weight: 600; cursor: pointer; color: var(--text-muted); border-bottom: 3px solid transparent; transition: all 0.2s;">
            <i class="fas fa-users"></i> Recipient Activity (<?php echo count($recipients); ?>)
        </button>
    </div>

    <!-- Tab 1: Overview & Links -->
    <div id="overview-tab" class="tab-content">
        <div class="card" style="margin: 0; padding: 25px;">
            <h3 style="margin-top: 0; margin-bottom: 20px;"><i class="fas fa-link" style="color: var(--primary);"></i> Link Click Performance</h3>
            <?php if (empty($linkClicks)): ?>
                <p style="color: var(--text-muted); text-align: center; padding: 30px 0;">No links were clicked in this campaign yet.</p>
            <?php else: ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #edf2f7; text-align: left;">
                            <th style="padding: 12px;">Link URL</th>
                            <th style="padding: 12px; width: 150px; text-align: center;">Unique Clicks</th>
                            <th style="padding: 12px; width: 150px; text-align: center;">Total Clicks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($linkClicks as $link): ?>
                            <tr style="border-bottom: 1px solid #edf2f7;">
                                <td style="padding: 15px 12px; word-break: break-all;">
                                    <a href="<?php echo htmlspecialchars($link['url']); ?>" target="_blank" style="color: var(--primary); text-decoration: none; font-weight: 500;">
                                        <?php echo htmlspecialchars($link['url']); ?>
                                    </a>
                                </td>
                                <td style="padding: 15px 12px; text-align: center; font-weight: bold; color: #2d3748;">
                                    <?php echo $link['unique_clicks']; ?>
                                </td>
                                <td style="padding: 15px 12px; text-align: center; font-weight: bold; color: #4a5568;">
                                    <?php echo $link['total_clicks']; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab 2: Recipient Details -->
    <div id="recipients-tab" class="tab-content" style="display: none;">
        
        <div class="card" style="margin: 0; padding: 25px;">
            <!-- Filters -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div style="display: flex; gap: 10px;">
                    <button onclick="filterRecipients('all')" class="filter-btn active-filter" style="padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; background: white; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s;">All</button>
                    <button onclick="filterRecipients('opened')" class="filter-btn" style="padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; background: white; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s;">Opened</button>
                    <button onclick="filterRecipients('clicked')" class="filter-btn" style="padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; background: white; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s;">Clicked</button>
                    <button onclick="filterRecipients('unsubscribed')" class="filter-btn" style="padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; background: white; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s;">Unsubscribed</button>
                    <button onclick="filterRecipients('failed')" class="filter-btn" style="padding: 6px 12px; border: 1px solid #cbd5e0; border-radius: 20px; background: white; cursor: pointer; font-size: 13px; font-weight: 500; transition: all 0.2s;">Failed</button>
                </div>
                <input type="text" id="recipientSearch" onkeyup="searchRecipients()" placeholder="Search by email or name..." style="padding: 8px 15px; border: 1px solid #cbd5e0; border-radius: 6px; width: 250px; font-size: 14px;">
            </div>

            <table id="recipientsTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #edf2f7; text-align: left;">
                        <th style="padding: 12px;">Contact</th>
                        <th style="padding: 12px; width: 150px; text-align: center;">Delivery Status</th>
                        <th style="padding: 12px; width: 180px;">Sent At</th>
                        <th style="padding: 12px; width: 180px;">Opened At</th>
                        <th style="padding: 12px; width: 180px;">Clicked At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recipients)): ?>
                        <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 30px;">No recipient data found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recipients as $r): 
                            // Determine display status and classes
                            $statusLabel = 'Delivered';
                            $statusClass = 'status-sent';
                            $rowFilterStatus = 'sent';

                            if ($r['status'] === 'failed') {
                                $statusLabel = 'Failed';
                                $statusClass = 'status-bounced';
                                $rowFilterStatus = 'failed';
                            } elseif ($r['status'] === 'unsubscribed') {
                                $statusLabel = 'Unsubscribed';
                                $statusClass = 'status-unsubscribed';
                                $rowFilterStatus = 'unsubscribed';
                            } elseif ($r['clicked_at']) {
                                $statusLabel = 'Clicked';
                                $statusClass = 'status-active';
                                $rowFilterStatus = 'clicked';
                            } elseif ($r['opened_at']) {
                                $statusLabel = 'Opened';
                                $statusClass = 'status-pending';
                                $rowFilterStatus = 'opened';
                            }
                        ?>
                            <tr class="recipient-row" data-status="<?php echo $rowFilterStatus; ?>" style="border-bottom: 1px solid #edf2f7;">
                                <td style="padding: 15px 12px;">
                                    <strong style="color: #2d3748;"><?php echo htmlspecialchars($r['first_name'] . ' ' . $r['last_name']); ?></strong><br>
                                    <span style="font-size: 13px; color: var(--text-muted);"><?php echo htmlspecialchars($r['email']); ?></span>
                                </td>
                                <td style="padding: 15px 12px; text-align: center;">
                                    <span class="status-pill <?php echo $statusClass; ?>" style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold;">
                                        <?php echo $statusLabel; ?>
                                    </span>
                                </td>
                                <td style="padding: 15px 12px; color: #4a5568; font-size: 13px;">
                                    <?php echo $r['sent_at'] ? date('M d, Y H:i:s', strtotime($r['sent_at'])) : '-'; ?>
                                </td>
                                <td style="padding: 15px 12px; color: #4a5568; font-size: 13px;">
                                    <?php echo $r['opened_at'] ? date('M d, Y H:i:s', strtotime($r['opened_at'])) : '-'; ?>
                                </td>
                                <td style="padding: 15px 12px; color: #4a5568; font-size: 13px;">
                                    <?php echo $r['clicked_at'] ? date('M d, Y H:i:s', strtotime($r['clicked_at'])) : '-'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<style>
/* CSS overrides or custom styles for tabs */
.tab-btn.active-tab {
    color: var(--primary) !important;
    border-bottom: 3px solid var(--primary) !important;
}
.tab-btn:hover {
    color: var(--primary);
}
.filter-btn.active-filter {
    background: var(--primary) !important;
    color: white !important;
    border-color: var(--primary) !important;
}
.filter-btn:hover:not(.active-filter) {
    background: #f7fafc;
}
</style>

<script>
// Tab switcher
function switchTab(tabId, btn) {
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    document.getElementById(tabId).style.display = 'block';

    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('active-tab');
    });
    btn.classList.add('active-tab');
}

// Client-side recipient filter
function filterRecipients(status) {
    // Update active filter button styling
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active-filter');
    });
    event.currentTarget.classList.add('active-filter');

    // Show/hide rows
    const rows = document.querySelectorAll('.recipient-row');
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        if (status === 'all') {
            row.style.display = '';
        } else if (status === 'opened') {
            // Opened matches either "opened" or "clicked"
            if (rowStatus === 'opened' || rowStatus === 'clicked') {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        } else {
            row.style.display = (rowStatus === status) ? '' : 'none';
        }
    });
}

// Client-side search
function searchRecipients() {
    const input = document.getElementById('recipientSearch').value.toLowerCase();
    const rows = document.querySelectorAll('.recipient-row');
    
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? '' : 'none';
    });
}

// Render Charts on load
document.addEventListener("DOMContentLoaded", function() {
    const sent = <?php echo $stats['sent']; ?>;
    const opened = <?php echo $stats['opened']; ?>;
    const unopened = sent - opened;

    const clicked = <?php echo $stats['clicked']; ?>;
    const unclicked = opened - clicked;

    // 1. Opens Chart
    new Chart(document.getElementById('opensChart'), {
        type: 'doughnut',
        data: {
            labels: ['Opened', 'Unopened'],
            datasets: [{
                data: [opened, unopened],
                backgroundColor: ['#48bb78', '#edf2f7'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // 2. Clicks Chart (Clicks vs Unclicked Opens)
    new Chart(document.getElementById('clicksChart'), {
        type: 'doughnut',
        data: {
            labels: ['Clicked', 'Not Clicked'],
            datasets: [{
                data: [clicked, unclicked],
                backgroundColor: ['#4299e1', '#edf2f7'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
