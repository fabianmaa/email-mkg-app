<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-filter"></i> Segments</h1>
    <a href="index.php?route=segments/create" class="btn btn-primary"><i class="fas fa-plus"></i> Create Segment</a>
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
                <th>Segment Name</th>
                <th>Target List</th>
                <th>Criteria Match</th>
                <th>Active Contacts</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($segments)): ?>
            <tr>
                <td colspan="6" style="text-align: center; color: #999; padding: 30px;">No segments created yet. Create one to target your emails!</td>
            </tr>
            <?php else: ?>
                <?php foreach ($segments as $s): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                    <td>
                        <?php if ($s['list_name']): ?>
                            <span class="status-pill" style="background: #e2e8f0; color: #475569;"><i class="fas fa-list-ul"></i> <?php echo htmlspecialchars($s['list_name']); ?></span>
                        <?php else: ?>
                            <span class="status-pill" style="background: #f1f5f9; color: #64748b;"><i class="fas fa-globe"></i> Global (All Contacts)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status-pill" style="background: #e0f2fe; color: #0369a1; font-weight: bold;">
                            Match <?php echo strtoupper($s['match_type']); ?> Rules
                        </span>
                    </td>
                    <td>
                        <strong style="color: var(--primary); font-size: 15px;"><i class="fas fa-users"></i> <?php echo $s['contact_count']; ?></strong>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($s['created_at'])); ?></td>
                    <td>
                        <a href="index.php?route=segments/edit&id=<?php echo $s['id']; ?>" style="color: #1877f2; text-decoration: none; margin-right: 15px;" title="Edit Segment">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="index.php?route=segments/delete&id=<?php echo $s['id']; ?>" onclick="return confirm('Are you sure you want to delete this segment? Campaigns linked to it will revert to full list sending.');" style="color: #dc3545; text-decoration: none;" title="Delete Segment">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
