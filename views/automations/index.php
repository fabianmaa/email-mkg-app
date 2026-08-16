<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-magic"></i> Marketing Automations</h1>
    <a href="index.php?route=automations/create" class="btn btn-primary"><i class="fas fa-plus"></i> Create Autoresponder</a>
</div>

<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success" style="background: #e6fffa; color: #234e52; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-error" style="background: #fff5f5; color: #c53030; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
    </div>
<?php endif; ?>

<div class="card">
    <table>
        <thead>
            <tr>
                <th style="width: 20%;">Automation Name</th>
                <th style="width: 22%;">Trigger Event</th>
                <th style="width: 33%;">Sequence Steps & Timelines</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 10%;">Activity Stats</th>
                <th style="width: 5%;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($automations)): ?>
            <tr>
                <td colspan="6" style="text-align: center; color: #999; padding: 30px;">No automations set up yet. Create one to automate welcome emails, follow-ups, and tags triggers!</td>
            </tr>
            <?php else: ?>
                <?php foreach ($automations as $a): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($a['name']); ?></strong>
                    </td>
                    <td>
                        <?php 
                            $triggerLabel = '';
                            $triggerIcon = 'fa-bolt';
                            
                            switch ($a['trigger_type']) {
                                case 'list_join':
                                    $triggerLabel = 'Joined List';
                                    $triggerIcon = 'fa-list-ul';
                                    break;
                                case 'form_submit':
                                    $triggerLabel = 'Submitted Form';
                                    $triggerIcon = 'fa-wpforms';
                                    break;
                                case 'tag_added':
                                    $triggerLabel = 'Tag Attached';
                                    $triggerIcon = 'fa-tag';
                                    break;
                            }
                        ?>
                        <span class="status-pill" style="background: #f1f5f9; color: #475569; font-size: 12px; display: inline-block; padding: 6px 10px;">
                            <i class="fas <?php echo $triggerIcon; ?>"></i> <strong><?php echo $triggerLabel; ?>:</strong> <?php echo htmlspecialchars($a['trigger_value']); ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <?php 
                                $steps = $this->automationModel->getSteps($a['id']);
                                foreach ($steps as $s):
                            ?>
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 6px 12px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="font-weight: bold; background: #6366f1; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px;">Paso <?php echo $s['step_number']; ?></span>
                                        <span style="color: #334155; font-weight: 600;"><i class="fas fa-envelope" style="color: #64748b; font-size: 11px;"></i> <?php echo htmlspecialchars($s['template_name']); ?></span>
                                    </div>
                                    <span style="color: #d97706; font-size: 11px; font-weight: bold; background: #fffbe6; padding: 2px 6px; border-radius: 4px;"><i class="fas fa-clock"></i> Esperar <?php echo $s['delay_value'] . ' ' . $s['delay_unit']; ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </td>
                    <td>
                        <span class="status-pill status-<?php echo ($a['status'] === 'active') ? 'active' : 'draft'; ?>">
                            <?php echo ucfirst($a['status']); ?>
                        </span>
                    </td>
                    <td>
                        <div style="font-size: 13px;">
                            <span title="Emails Sent"><i class="fas fa-paper-plane" style="color: #4a5568;"></i> Sent: <strong><?php echo $a['sent_count']; ?></strong></span><br>
                            <span title="Queue Pending"><i class="fas fa-hourglass-half" style="color: #d97706;"></i> Queued: <strong><?php echo $a['pending_count']; ?></strong></span>
                        </div>
                    </td>
                    <td>
                        <a href="index.php?route=automations/edit&id=<?php echo $a['id']; ?>" style="color: #1877f2; text-decoration: none; margin-right: 15px;" title="Edit Automation">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="index.php?route=automations/delete&id=<?php echo $a['id']; ?>" onclick="return confirm('Are you sure you want to delete this automation flow? Pending queue entries will be purged.');" style="color: #dc3545; text-decoration: none;" title="Delete Automation">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
