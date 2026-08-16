<header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1><i class="fas fa-users"></i> Contacts</h1>
            <div>
                <a href="index.php?route=import" class="btn btn-outline" style="margin-right: 10px;"><i class="fas fa-file-import"></i> Import CSV</a>
                <a href="index.php?route=contacts/create" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Contact</a>
            </div>
        </header>

        <?php if (isset($_SESSION['flash_success'])): ?>
            <div class="alert" style="background: #e6fffa; color: #234e52; border-color: #b2f5ea; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash_error'])): ?>
            <div class="alert" style="background: #fff5f5; color: #c53030; border-color: #feb2b2; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999;">No contacts found.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($contact['first_name'] . ' ' . $contact['last_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($contact['email']); ?></td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 11px; color: #64748b;">
                                    <?php if(!empty($contact['company'])): ?>
                                        <span title="Company"><i class="fas fa-building" style="width: 14px; text-align: center;"></i> <?php echo htmlspecialchars($contact['company']); ?></span>
                                    <?php endif; ?>
                                    <?php if(!empty($contact['job_title'])): ?>
                                        <span title="Job Title"><i class="fas fa-id-badge" style="width: 14px; text-align: center;"></i> <?php echo htmlspecialchars($contact['job_title']); ?></span>
                                    <?php endif; ?>
                                    <?php if(!empty($contact['phone'])): ?>
                                        <span title="Phone"><i class="fas fa-phone" style="width: 14px; text-align: center;"></i> <?php echo htmlspecialchars($contact['phone']); ?></span>
                                    <?php endif; ?>
                                    <?php if(!empty($contact['country']) || !empty($contact['city'])): ?>
                                        <span title="Location"><i class="fas fa-map-marker-alt" style="width: 14px; text-align: center;"></i> <?php echo htmlspecialchars(trim(($contact['city'] ?? '') . ' ' . ($contact['country'] ?? ''))); ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($contact['custom_fields'])): ?>
                                        <?php foreach($contact['custom_fields'] as $cf_key => $cf_val): ?>
                                            <?php if($cf_val !== ''): ?>
                                            <span title="Custom Field: <?php echo htmlspecialchars($cf_key); ?>"><i class="fas fa-fingerprint" style="width: 14px; text-align: center; color: #94a3b8;"></i> <?php echo htmlspecialchars($cf_val); ?></span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 5px;">
                                    <?php if (!empty($contact['tags'])): ?>
                                        <?php foreach ($contact['tags'] as $tag): ?>
                                            <span style="font-size: 10px; background: #edf2f7; padding: 2px 6px; border-radius: 10px;"><?php echo htmlspecialchars($tag['name']); ?></span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <span class="status-pill status-<?php echo $contact['status']; ?>"><?php echo $contact['status']; ?></span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($contact['created_at'])); ?></td>
                            <td>
                                <a href="index.php?route=contacts/edit&id=<?php echo $contact['id']; ?>" style="color: #1877f2; text-decoration: none; margin-right: 15px;" title="Edit Contact">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="javascript:void(0)" 
                                   onclick="openDeleteModal(<?php echo $contact['id']; ?>, '<?php echo htmlspecialchars($contact['email']); ?>')" 
                                   style="color: #dc3545; text-decoration: none;" 
                                   title="Delete Contact">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center;">
            <div style="background: white; padding: 30px; border-radius: 12px; width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                <h2 style="margin-top: 0; color: #d9534f;"><i class="fas fa-exclamation-triangle"></i> Are you sure?</h2>
                <p style="color: #666; font-size: 14px; line-height: 1.5;">This action cannot be undone. You are about to delete <strong id="deleteEmailDisplay"></strong> from your list.</p>
                
                <div style="margin: 20px 0;">
                    <label style="display: block; font-size: 12px; color: #999; margin-bottom: 8px; text-transform: uppercase; font-weight: bold;">Type <strong>DELETE</strong> to confirm</label>
                    <input type="text" id="deleteConfirmInput" placeholder="DELETE" 
                           style="width: 100%; padding: 12px; border: 2px solid #eee; border-radius: 6px; box-sizing: border-box; font-weight: bold; text-align: center;">
                </div>

                <div style="display: flex; gap: 10px;">
                    <button onclick="closeDeleteModal()" class="btn btn-outline" style="flex: 1; justify-content: center;">Cancel</button>
                    <a id="finalDeleteBtn" href="#" class="btn btn-primary" style="flex: 1; justify-content: center; background: #d9534f; border-color: #d43f3a; opacity: 0.5; pointer-events: none;">Delete Contact</a>
                </div>
            </div>
        </div>

        <script>
            let contactToDelete = null;
            const modal = document.getElementById('deleteModal');
            const confirmInput = document.getElementById('deleteConfirmInput');
            const deleteBtn = document.getElementById('finalDeleteBtn');
            const emailDisplay = document.getElementById('deleteEmailDisplay');

            function openDeleteModal(id, email) {
                contactToDelete = id;
                emailDisplay.innerText = email;
                modal.style.display = 'flex';
                confirmInput.value = '';
                deleteBtn.style.opacity = '0.5';
                deleteBtn.style.pointerEvents = 'none';
                confirmInput.focus();
            }

            function closeDeleteModal() {
                modal.style.display = 'none';
                contactToDelete = null;
            }

            confirmInput.addEventListener('input', (e) => {
                if (e.target.value === 'DELETE') {
                    deleteBtn.style.opacity = '1';
                    deleteBtn.style.pointerEvents = 'auto';
                    deleteBtn.href = `index.php?route=contacts/delete&id=${contactToDelete}`;
                } else {
                    deleteBtn.style.opacity = '0.5';
                    deleteBtn.style.pointerEvents = 'none';
                }
            });

            // Close modal if clicking outside
            window.onclick = function(event) {
                if (event.target == modal) {
                    closeDeleteModal();
                }
            }
        </script>
</content>
