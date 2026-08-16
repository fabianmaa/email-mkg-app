        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1><i class="fas fa-list"></i> Email Lists</h1>
            <a href="index.php?route=lists/create" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Create New List</a>
        </header>

        <?php if (empty($lists)): ?>
            <div class="card">
                <p style="color: #999; text-align: center; margin: 0;">No lists created yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($lists as $list): ?>
                <div class="card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="flex: 1;">
                        <h3 style="margin: 0; color: var(--primary);"><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($list['name']); ?></h3>
                        <p style="margin: 5px 0 10px; color: #666; font-size: 14px;"><?php echo htmlspecialchars($list['description']); ?></p>
                        <div style="background: #f1f3f5; padding: 10px; border-radius: 4px; display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                            <div style="flex: 1; overflow: hidden;">
                                <span style="font-size: 11px; color: #666; display: block; margin-bottom: 3px; font-weight: bold;"><i class="fas fa-link"></i> Public Subscribe Link:</span>
                                <code id="link-<?php echo $list['id']; ?>" style="font-size: 11px; color: var(--primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block;">
                                    <?php echo 'http://' . $_SERVER['HTTP_HOST'] . explode('?', $_SERVER['REQUEST_URI'])[0] . '?route=subscribe&list=' . $list['id']; ?>
                                </code>
                            </div>
                            <button class="btn btn-outline" onclick="copyToClipboard('link-<?php echo $list['id']; ?>', this)" 
                                    style="padding: 5px 10px; font-size: 10px; height: 32px; min-width: 80px; justify-content: center;" title="Copy Link">
                                <i class="fas fa-copy"></i> <span>Copy</span>
                            </button>
                        </div>
                    </div>
                    <div>
                        <a href="index.php?route=lists/view&id=<?php echo $list['id']; ?>" class="btn btn-outline"><i class="fas fa-users-cog"></i> Manage Members</a>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <script>
                function copyToClipboard(id, btn) {
                    const text = document.getElementById(id).innerText.trim();
                    const originalContent = btn.innerHTML;

                    function showSuccess() {
                        btn.style.borderColor = '#28a745';
                        btn.style.color = '#28a745';
                        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                        setTimeout(() => {
                            btn.style.borderColor = '';
                            btn.style.color = '';
                            btn.innerHTML = originalContent;
                        }, 2000);
                    }

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(showSuccess);
                    } else {
                        const textArea = document.createElement("textarea");
                        textArea.value = text;
                        textArea.style.position = "fixed";
                        textArea.style.left = "-999999px";
                        textArea.style.top = "-999999px";
                        document.body.appendChild(textArea);
                        textArea.focus();
                        textArea.select();
                        try {
                            document.execCommand('copy');
                            showSuccess();
                        } catch (err) {
                            console.error('Fallback copy failed', err);
                        }
                        document.body.removeChild(textArea);
                    }
                }
            </script>
        <?php endif; ?>
