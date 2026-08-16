        <h1><i class="fas fa-user-plus"></i> Add New Contact</h1>
        
        <div class="card" style="max-width: 600px;">
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">First Name</label>
                        <input type="text" name="first_name" placeholder="John" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Last Name</label>
                        <input type="text" name="last_name" placeholder="Doe" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Email Address <span style="color: red;">*</span></label>
                    <input type="email" name="email" required placeholder="john.doe@example.com" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">
                <h3 style="font-size: 15px; margin-bottom: 15px; color: #334155;"><i class="fas fa-address-card"></i> Contact Details</h3>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Phone Number</label>
                        <input type="text" name="phone" placeholder="+1 555-0123" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Company</label>
                        <input type="text" name="company" placeholder="Acme Corp" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Job Title</label>
                        <input type="text" name="job_title" placeholder="Marketing Director" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">City</label>
                        <input type="text" name="city" placeholder="New York" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Country</label>
                    <select name="country" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white;">
                        <option value="">- Select a Country -</option>
                        <?php foreach ($countries as $code => $name): ?>
                            <option value="<?php echo $code; ?>"><?php echo htmlspecialchars($name); ?> (<?php echo $code; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if (!empty($customFields)): ?>
                <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">
                <h3 style="font-size: 15px; margin-bottom: 15px; color: #334155;"><i class="fas fa-sliders-h"></i> Custom Fields</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <?php foreach ($customFields as $field): ?>
                        <div>
                            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><?php echo htmlspecialchars($field['label']); ?></label>
                            <?php if ($field['type'] === 'boolean'): ?>
                                <select name="custom_fields[<?php echo htmlspecialchars($field['name']); ?>]" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                                    <option value="">- Select -</option>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            <?php else: ?>
                                <input type="<?php echo $field['type'] === 'date' ? 'date' : ($field['type'] === 'number' ? 'number' : 'text'); ?>" 
                                       name="custom_fields[<?php echo htmlspecialchars($field['name']); ?>]" 
                                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <hr style="border: none; border-top: 1px solid #eee; margin: 25px 0;">

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-list-ul"></i> Target Lists</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #eee;">
                        <?php if (empty($lists)): ?>
                            <small style="color: #999;">No active lists. <a href="index.php?route=lists/create">Create one</a></small>
                        <?php else: ?>
                            <?php foreach ($lists as $list): ?>
                                <label style="font-weight: normal; font-size: 13px; background: white; padding: 6px 12px; border-radius: 4px; border: 1px solid #ddd; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                                    <input type="checkbox" name="lists[]" value="<?php echo $list['id']; ?>" style="margin: 0;">
                                    <?php echo htmlspecialchars($list['name']); ?>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-tags"></i> Tags</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; background: #f8f9fa; padding: 15px; border-radius: 6px; border: 1px solid #eee;">
                        <?php if (empty($tags)): ?>
                            <small style="color: #999;">No tags available. <a href="index.php?route=tags">Create one</a></small>
                        <?php else: ?>
                            <?php foreach ($tags as $tag): ?>
                                <label style="font-weight: normal; font-size: 13px; background: white; padding: 6px 12px; border-radius: 4px; border: 1px solid #ddd; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                                    <input type="checkbox" name="tags[]" value="<?php echo $tag['id']; ?>" style="margin: 0;">
                                    <?php echo htmlspecialchars($tag['name']); ?>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;"><i class="fas fa-save"></i> Save Contact</button>
                    <a href="index.php?route=contacts" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
