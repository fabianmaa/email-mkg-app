<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-wpforms"></i> Forms</h1>
    <a href="index.php?route=forms/create" class="btn btn-primary"><i class="fas fa-plus"></i> Create Form</a>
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
                <th>Name</th>
                <th>Status</th>
                <th>Date Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($forms)): ?>
            <tr>
                <td colspan="4" style="text-align: center; color: #999; padding: 20px;">No forms found. Create one to start capturing leads!</td>
            </tr>
            <?php else: ?>
                <?php foreach ($forms as $form): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($form['name']); ?></strong></td>
                    <td>
                        <span class="status-pill status-<?php echo $form['status']; ?>"><?php echo $form['status']; ?></span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($form['created_at'])); ?></td>
                    <td>
                        <a href="index.php?route=forms/embed&id=<?php echo $form['id']; ?>" class="btn btn-outline" style="padding: 4px 8px; font-size: 12px; margin-right: 5px;"><i class="fas fa-code"></i> Embed</a>
                        <a href="index.php?route=forms/edit&id=<?php echo $form['id']; ?>" style="color: #1877f2; text-decoration: none; margin-right: 15px;" title="Edit Form">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="index.php?route=forms/delete&id=<?php echo $form['id']; ?>" onclick="return confirm('Are you sure you want to delete this form?');" style="color: #dc3545; text-decoration: none;" title="Delete Form">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
