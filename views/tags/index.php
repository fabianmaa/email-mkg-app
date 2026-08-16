        <h1><i class="fas fa-tags"></i> Manage Tags</h1>
        
        <div class="card">
            <form method="POST" action="index.php?route=tags/create" style="display: flex; gap: 10px; margin-bottom: 20px;">
                <input type="text" name="name" placeholder="New Tag Name (e.g. VIP, Leads)" required style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; flex: 1;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Tag</button>
            </form>

            <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 20px;">
            
            <h3 style="font-size: 14px; color: var(--text-muted); text-transform: uppercase; margin-bottom: 15px;">Existing Tags</h3>
            <div class="tag-list">
                <?php if (empty($tags)): ?>
                    <p style="color: #999; font-size: 14px;">No tags created yet.</p>
                <?php else: ?>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <?php foreach ($tags as $tag): ?>
                            <span style="background: #e2e8f0; color: #4a5568; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 500;">
                                <i class="fas fa-tag" style="font-size: 11px; margin-right: 5px; opacity: 0.7;"></i> 
                                <?php echo htmlspecialchars($tag['name']); ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
