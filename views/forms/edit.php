<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-edit"></i> Edit Form</h1>
    <a href="index.php?route=forms" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Forms</a>
</div>

<form action="index.php?route=forms/update" method="POST" class="card">
    <input type="hidden" name="id" value="<?php echo $form['id']; ?>">
    <div style="display: flex; gap: 40px;">
        
        <!-- General Settings -->
        <div style="flex: 1;">
            <h3 style="margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">General Settings</h3>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Form Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($form['name']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Assign Leads to List (Optional)</label>
                <select name="list_id" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white;">
                    <option value="">-- Do not assign to a list --</option>
                    <?php foreach($lists as $list): ?>
                        <option value="<?php echo $list['id']; ?>" <?php echo $form['list_id'] == $list['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($list['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Theme Color</label>
                <input type="color" name="theme_color" value="<?php echo htmlspecialchars($form['theme_color']); ?>" style="width: 100%; height: 40px; border: 1px solid #ddd; border-radius: 6px; padding: 2px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Button Text</label>
                <input type="text" name="button_text" value="<?php echo htmlspecialchars($form['button_text']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Success Message</label>
                <input type="text" name="success_message" value="<?php echo htmlspecialchars($form['success_message']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Status</label>
                <select name="status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white;">
                    <option value="active" <?php echo $form['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $form['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Fields Selection -->
        <div style="flex: 1; border-left: 1px solid #eee; padding-left: 40px;">
            <h3 style="margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Form Fields</h3>
            
            <p style="font-size: 14px; color: #666; margin-bottom: 20px;">Select the fields you want to include in this form. Email is always required.</p>

            <?php 
                // Index current fields
                $currentFields = [];
                foreach ($form['fields'] as $f) {
                    $currentFields[$f['field_name']] = $f;
                }
            ?>

            <!-- Fixed Email Field -->
            <div style="margin-bottom: 15px; background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #e9ecef;">
                <label style="display: flex; align-items: center; gap: 10px; font-weight: bold; margin-bottom: 10px;">
                    <input type="checkbox" checked disabled> Email Address
                </label>
                <div style="margin-left: 25px; display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label style="font-size: 12px; color: #666;">Label Text</label>
                        <input type="text" name="labels[email]" value="<?php echo htmlspecialchars($currentFields['email']['label_text'] ?? 'Email Address'); ?>" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                </div>
            </div>

            <?php 
                // Core fields
                $availableFields = [
                    'first_name' => 'First Name',
                    'last_name' => 'Last Name',
                    'phone' => 'Phone',
                    'company' => 'Company',
                    'job_title' => 'Job Title',
                    'country' => 'Country',
                    'city' => 'City'
                ];
                // Add custom fields
                foreach ($customFields as $cf) {
                    $availableFields[$cf['name']] = $cf['label'] . ' (Custom)';
                }
            ?>

            <?php foreach ($availableFields as $key => $title): 
                $isActive = isset($currentFields[$key]);
                $lbl = $isActive ? $currentFields[$key]['label_text'] : str_replace(' (Custom)', '', $title);
                $req = $isActive && $currentFields[$key]['is_required'];
            ?>
            <div style="margin-bottom: 15px; background: #fff; padding: 15px; border-radius: 6px; border: 1px solid #e9ecef;">
                <label style="display: flex; align-items: center; gap: 10px; font-weight: bold; margin-bottom: 10px; cursor: pointer;">
                    <input type="checkbox" name="fields[]" value="<?php echo $key; ?>" onchange="toggleFieldOptions('<?php echo $key; ?>')" <?php echo $isActive ? 'checked' : ''; ?>> <?php echo htmlspecialchars($title); ?>
                </label>
                <div id="opts_<?php echo $key; ?>" style="display: <?php echo $isActive ? 'block' : 'none'; ?>; margin-left: 25px;">
                    <div style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <div style="flex: 1;">
                            <label style="font-size: 12px; color: #666;">Label Text</label>
                            <input type="text" name="labels[<?php echo $key; ?>]" value="<?php echo htmlspecialchars($lbl); ?>" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                    </div>
                    <label style="font-size: 13px; display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" name="required[<?php echo $key; ?>]" value="1" <?php echo $req ? 'checked' : ''; ?>> Make this field required
                    </label>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

    <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; text-align: right;">
        <button type="submit" class="btn btn-primary" style="padding: 12px 24px; font-size: 16px;"><i class="fas fa-save"></i> Update Form</button>
    </div>
</form>

<script>
function toggleFieldOptions(key) {
    const cb = document.querySelector('input[value="'+key+'"]');
    const opts = document.getElementById('opts_' + key);
    if (cb.checked) {
        opts.style.display = 'block';
    } else {
        opts.style.display = 'none';
    }
}
</script>
