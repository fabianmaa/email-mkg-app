        <header style="margin-bottom: 30px;">
            <a href="index.php?route=lists" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-arrow-left"></i> Back to Lists</a>
            <h1 style="margin-top: 15px; display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-layer-group" style="color: var(--primary);"></i> <?php echo htmlspecialchars($list['name']); ?>
            </h1>
            <p style="color: var(--text-muted); margin-top: -10px;"><?php echo htmlspecialchars($list['description']); ?></p>
            
            <div style="background: #e7f3ff; border: 1px solid #cce5ff; padding: 15px; border-radius: 8px; margin-top: 20px; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <span style="font-size: 12px; color: #004085; font-weight: bold; text-transform: uppercase;"><i class="fas fa-link"></i> Public Subscribe Link</span>
                    <br>
                    <code id="subscribeLink" style="font-size: 13px; color: #004085;"><?php echo 'http://' . $_SERVER['HTTP_HOST'] . explode('?', $_SERVER['REQUEST_URI'])[0] . '?route=subscribe&list=' . $list['id']; ?></code>
                </div>
                <button class="btn btn-outline" onclick="copyToClipboard('subscribeLink', this)" style="font-size: 11px; padding: 5px 15px; transition: all 0.3s; width: 100px; justify-content: center;">
                    <i class="fas fa-copy"></i> <span>Copy</span>
                </button>
            </div>
        </header>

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

                // Modern API
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(showSuccess);
                } else {
                    // Fallback for non-secure contexts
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

        <section class="card">
            <h3 style="margin-top: 0; display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fas fa-users-viewfinder"></i> List Members</span>
                <span class="status-pill status-active" style="font-size: 10px;"><?php echo count($members); ?> Contacts</span>
            </h3>
            
            <?php if (empty($members)): ?>
                <div style="text-align: center; padding: 40px 0; color: #999;">
                    <i class="fas fa-user-slash" style="font-size: 40px; margin-bottom: 15px; opacity: 0.3;"></i>
                    <p>This list has no members yet.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($members as $contact): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td><span class="status-pill status-<?php echo $contact['status']; ?>"><?php echo $contact['status']; ?></span></td>
                                <td>
                                    <a href="index.php?route=lists/remove_member&list_id=<?php echo $list['id']; ?>&contact_id=<?php echo $contact['id']; ?>" class="btn-danger" style="font-size: 12px; text-decoration: none;" onclick="return confirm('Remove contact from this list?')">
                                        <i class="fas fa-user-minus"></i> Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

        <?php if (!empty($unsubscribed)): ?>
        <section class="card" style="background: #f8f9fa; border: 1px solid #dee2e6;">
            <h3 style="margin-top: 0; display: flex; justify-content: space-between; align-items: center; color: #6c757d;">
                <span><i class="fas fa-user-times"></i> Unsubscribed Members</span>
                <span class="status-pill status-unsubscribed" style="font-size: 10px;"><?php echo count($unsubscribed); ?> Contacts</span>
            </h3>
            <p style="font-size: 12px; color: #6c757d; margin-bottom: 15px;">These contacts previously opted into this list and have since unsubscribed. They do not count towards your active limits.</p>
            <table style="opacity: 0.8;">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($unsubscribed as $contact): ?>
                        <tr>
                            <td style="color: #6c757d;"><strong><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></strong></td>
                            <td style="color: #6c757d;"><?php echo htmlspecialchars($contact['email']); ?></td>
                            <td><span class="status-pill status-unsubscribed">unsubscribed</span></td>
                            <td>
                                <a href="index.php?route=lists/remove_member&list_id=<?php echo $list['id']; ?>&contact_id=<?php echo $contact['id']; ?>" class="btn-danger" style="font-size: 12px; text-decoration: none;" onclick="return confirm('Silently remove this history record from this list?')">
                                    <i class="fas fa-trash-alt"></i> Remove
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <?php endif; ?>

        <section class="card" style="border-left: 4px solid var(--primary);">
            <h3 style="margin-top: 0;"><i class="fas fa-user-plus"></i> Add Contacts to this List</h3>
            <p style="color: #666; font-size: 13px; margin-bottom: 20px;">Select existing contacts to add them to the <strong><?php echo htmlspecialchars($list['name']); ?></strong> audience.</p>
            
            <form method="POST" action="index.php?route=lists/add_members">
                <input type="hidden" name="list_id" value="<?php echo $list['id']; ?>">
                <div style="max-height: 300px; overflow-y: auto; border: 1px solid #eee; padding: 15px; margin-bottom: 20px; border-radius: 6px; background: #fafafa;">
                    <?php if (empty($not_in_list)): ?>
                        <p style="color: #999; text-align: center; margin: 20px 0; font-size: 14px;">All database contacts are already in this list.</p>
                    <?php else: ?>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <?php foreach ($not_in_list as $c): ?>
                                <label style="display: flex; align-items: center; gap: 10px; padding: 8px; background: white; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; font-size: 13px;">
                                    <input type="checkbox" name="contacts[]" value="<?php echo $c['id']; ?>">
                                    <div style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <strong><?php echo htmlspecialchars($c['first_name'] . ' ' . $c['last_name']); ?></strong>
                                        <br><small style="color: #999;"><?php echo htmlspecialchars($c['email']); ?></small>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (!empty($not_in_list)): ?>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;"><i class="fas fa-check-double"></i> Add Selected Contacts</button>
                <?php endif; ?>
            </form>
        </section>
