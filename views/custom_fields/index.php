<?php require ROOT_PATH . '/views/layout/header.php'; ?>

<div class="header">
    <div class="header-content">
        <h1>Custom Fields</h1>
        <p>Manage dynamic fields for your contacts.</p>
    </div>
    <div class="header-actions">
        <a href="index.php?route=customFields/create" class="btn btn-primary"><i class="fas fa-plus"></i> New Field</a>
    </div>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Label</th>
                <th>Internal Tag</th>
                <th>Type</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($fields)): ?>
            <tr>
                <td colspan="5" style="text-align: center; color: #64748b; padding: 30px;">
                    No custom fields found. Add one to collect more data about your contacts.
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($fields as $field): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($field['label']); ?></strong></td>
                    <td><code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #475569;">{{<?php echo htmlspecialchars($field['name']); ?>}}</code></td>
                    <td>
                        <span style="background: #e2e8f0; padding: 2px 8px; border-radius: 12px; font-size: 12px; color: #334155; text-transform: uppercase;">
                            <?php echo htmlspecialchars($field['type']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M j, Y', strtotime($field['created_at'])); ?></td>
                    <td class="actions">
                        <a href="index.php?route=customFields/edit&id=<?php echo $field['id']; ?>" class="btn-icon" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="index.php?route=customFields/delete" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this field? This will delete all contact data associated with it.');">
                            <input type="hidden" name="id" value="<?php echo $field['id']; ?>">
                            <button type="submit" class="btn-icon text-danger" title="Delete" style="background: none; border: none; cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require ROOT_PATH . '/views/layout/footer.php'; ?>
