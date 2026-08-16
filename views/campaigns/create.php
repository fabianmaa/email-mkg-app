        <h1><i class="fas fa-plus-square"></i> New Email Campaign</h1>
        
        <div class="card" style="max-width: 600px;">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Set up your campaign details. You will be able to review and launch it in the next step.</p>
            
            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Internal Campaign Name <span style="color: red;">*</span></label>
                    <input type="text" name="name" placeholder="e.g. May Promotion - VIPs" required 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    <small style="color: #999; font-size: 11px;">Recipients won't see this name.</small>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-file-code"></i> Select Design Template</label>
                    <select name="template_id" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: white;">
                        <option value="">-- Choose a template --</option>
                        <?php foreach ($templates as $t): ?>
                            <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-users"></i> Target Audience List <span style="color: red;">*</span></label>
                    <select name="list_id" id="list_id" required onchange="filterSegments()" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: white;">
                        <option value="">-- Choose recipient list --</option>
                        <?php foreach ($lists as $l): ?>
                            <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-filter"></i> Target Segment (Optional)</label>
                    <select name="segment_id" id="segment_id" onchange="triggerPreview()" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: white;">
                        <option value="">-- Entire List (No Segment) --</option>
                        <?php foreach ($segments as $s): ?>
                            <option value="<?php echo $s['id']; ?>" data-list="<?php echo $s['list_id'] ?: ''; ?>">
                                <?php echo htmlspecialchars($s['name']); ?> <?php echo !$s['list_id'] ? '(Global)' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-arrow-right"></i> Prepare Launch</button>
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
