        <h1><i class="fas fa-edit"></i> Edit Campaign</h1>
        
        <div class="card" style="max-width: 600px;">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Update your campaign details. If this campaign was scheduled, saving will revert it to draft status.</p>
            
            <form method="POST">
                <div class="form-group">
                    <label>Internal Campaign Name <span style="color: var(--danger);">*</span></label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($campaign['name']); ?>" required>
                    <small style="color: var(--text-muted); font-size: 11px;">Recipients won't see this name.</small>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-file-code" style="color: var(--text-muted);"></i> Select Design Template</label>
                    <select name="template_id" required>
                        <option value="">-- Choose a template --</option>
                        <?php foreach ($templates as $t): ?>
                            <option value="<?php echo $t['id']; ?>" <?php echo ($t['id'] == $campaign['template_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($t['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label><i class="fas fa-users" style="color: var(--text-muted);"></i> Target Audience List <span style="color: var(--danger);">*</span></label>
                    <select name="list_id" id="list_id" required onchange="filterSegments()">
                        <option value="">-- Choose recipient list --</option>
                        <?php foreach ($lists as $l): ?>
                            <option value="<?php echo $l['id']; ?>" <?php echo ($l['id'] == $campaign['list_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($l['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label><i class="fas fa-filter" style="color: var(--text-muted);"></i> Target Segment (Optional)</label>
                    <select name="segment_id" id="segment_id">
                        <option value="">-- Entire List (No Segment) --</option>
                        <?php foreach ($segments as $s): ?>
                            <option value="<?php echo $s['id']; ?>" data-list="<?php echo $s['list_id'] ?: ''; ?>" <?php echo ($s['id'] == $campaign['segment_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($s['name']); ?> <?php echo !$s['list_id'] ? '(Global)' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-save"></i> Save Changes</button>
                    <a href="index.php?route=campaigns" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>

        <script>
        function filterSegments() {
            const listId = document.getElementById('list_id').value;
            const segmentSelect = document.getElementById('segment_id');
            const options = segmentSelect.querySelectorAll('option');

            options.forEach(opt => {
                const optListId = opt.getAttribute('data-list');
                if (opt.value === '') {
                    opt.style.display = '';
                } else if (optListId === '' || optListId === listId) {
                    opt.style.display = '';
                } else {
                    opt.style.display = 'none';
                }
            });

            // Reset selected segment if it's hidden now
            const selected = segmentSelect.selectedOptions[0];
            if (selected && selected.style.display === 'none') {
                segmentSelect.value = '';
            }
        }
        document.addEventListener('DOMContentLoaded', filterSegments);
        </script>
