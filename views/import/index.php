        <h1><i class="fas fa-file-import"></i> Import Contacts from CSV</h1>
        
        <div style="background: #fff9db; padding: 15px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #ffe066; color: #856404; font-size: 14px; display: flex; justify-content: space-between; align-items: flex-start;">
            <div style="line-height: 1.6;">
                <i class="fas fa-info-circle"></i> <strong>CSV Requirement:</strong> <br>
                The first row must be a header containing the internal tags of your fields (e.g. <code>email, first_name, company, vip_customer</code>). The columns can be in any order, but the names must match exactly.<br><br>
                <strong>Format Rules:</strong>
                <ul style="margin: 5px 0 0 20px; padding: 0;">
                    <li><strong>Boolean fields</strong> (like <code>vip_customer</code>) must be filled with <code>1</code> for Yes, or <code>0</code> for No.</li>
                    <li><strong>Date fields</strong> (like <code>birthday</code>) should follow the format <code>YYYY-MM-DD</code> (e.g., <code>1990-12-31</code>).</li>
                    <li><strong>Country field</strong> must use the standard 2-letter ISO Alpha-2 code (e.g., <code>US</code>, <code>CO</code>, <code>ES</code>). <a href="https://www.iso.org/obp/ui/#search/code/" target="_blank" style="color: #0284c7; text-decoration: underline;">Find ISO codes here</a>.</li>
                </ul>
            </div>
            <a href="index.php?route=import/downloadTemplate" class="btn btn-outline" style="white-space: nowrap; margin-left: 20px; background: white; margin-top: 5px;"><i class="fas fa-download"></i> Download Template</a>
        </div>

        <div class="card" style="max-width: 600px;">
            <form action="index.php?route=import/process" method="POST" enctype="multipart/form-data">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Select CSV File</label>
                    <input type="file" name="csv_file" accept=".csv" required 
                           style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Assign to Audience List</label>
                    <select name="list_id" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: white;">
                        <option value="0">-- No list / Just add to Contacts --</option>
                        <?php foreach ($lists as $l): ?>
                            <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 30px; background: #f8fafc; padding: 15px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;"><i class="fas fa-copy"></i> If a contact already exists:</label>
                    <div style="display: flex; gap: 20px; margin-top: 10px;">
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <input type="radio" name="duplicate_action" value="update" checked style="margin:0;">
                            <span><strong>Update</strong> their information with new data</span>
                        </label>
                        <label style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <input type="radio" name="duplicate_action" value="skip" style="margin:0;">
                            <span><strong>Skip</strong> them (ignore new data)</span>
                        </label>
                    </div>
                </div>

                <div style="background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 8px; margin-bottom: 25px;">
                    <label style="display: flex; align-items: flex-start; gap: 12px; cursor: pointer; line-height: 1.4;">
                        <input type="checkbox" id="consent_checkbox" name="consent" value="1" style="margin-top: 4px;"> 
                        <span style="font-size: 13px; color: #495057;">
                            I confirm that I have the <strong>explicit consent</strong> of these contacts to be included in my mailing list and to receive information from my organization, in accordance with anti-spam policies.
                        </span>
                    </label>
                </div>

                <button type="submit" id="import_button" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 15px; opacity: 0.5; cursor: not-allowed;" disabled>
                    <i class="fas fa-upload"></i> Start Import Process
                </button>
            </form>
        </div>

        <script>
            const consentCheckbox = document.getElementById('consent_checkbox');
            const importButton = document.getElementById('import_button');

            consentCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    importButton.disabled = false;
                    importButton.style.opacity = '1';
                    importButton.style.cursor = 'pointer';
                } else {
                    importButton.disabled = true;
                    importButton.style.opacity = '0.5';
                    importButton.style.cursor = 'not-allowed';
                }
            });
        </script>
