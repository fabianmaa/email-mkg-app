        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1><i class="fas fa-file-code"></i> Email Templates</h1>
            <a href="index.php?route=templates/choose" class="btn btn-primary"><i class="fas fa-plus"></i> New Template</a>
        </header>

        <div class="template-grid">
            <?php if (empty($templates)): ?>
                <div class="card" style="grid-column: 1 / -1; text-align: center;">
                    <p style="color: #999; margin: 0;">No templates found. Create your first design to get started.</p>
                </div>
            <?php else: ?>
                <?php foreach ($templates as $t): ?>
                    <div class="card">
                        <h3 style="margin-top: 0; color: var(--primary);"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($t['name']); ?></h3>
                        <p style="color: #666; font-size: 14px; margin-bottom: 15px;">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($t['subject']); ?>
                        </p>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; padding-top: 15px;">
                            <a href="index.php?route=templates/edit&id=<?php echo $t['id']; ?>" class="btn btn-outline"><i class="fas fa-pencil-alt"></i> Edit</a>
                            <a href="index.php?route=templates/delete&id=<?php echo $t['id']; ?>" class="btn-danger" onclick="return confirm('Delete this template?')" title="Delete"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
