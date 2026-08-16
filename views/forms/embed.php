<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-code"></i> Embed Form: <?php echo htmlspecialchars($form['name']); ?></h1>
    <div>
        <a href="index.php?route=forms/edit&id=<?php echo $form['id']; ?>" class="btn btn-outline" style="margin-right: 10px;"><i class="fas fa-edit"></i> Edit Form</a>
        <a href="index.php?route=forms" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Forms</a>
    </div>
</div>

<div style="display: flex; gap: 30px;">
    
    <div style="flex: 2;">
        
        <!-- Option B: JS Script -->
        <div class="card" style="margin-bottom: 30px;">
            <h2 style="margin-top: 0; display: flex; align-items: center; gap: 10px;"><i class="fab fa-js" style="color:#f7df1e;"></i> JavaScript Snippet (Recommended)</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
                Copy and paste this script wherever you want the form to appear on your website. Any changes you make to the form in the dashboard will automatically reflect on your site without needing to update this code.
            </p>
            
            <?php 
                $jsCode = "<script src=\"{$appUrl}/index.php?route=forms/serveScript&id={$form['id']}\"></script>";
            ?>
            <div style="position: relative;">
                <textarea readonly style="width: 100%; height: 80px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; font-size: 13px; color: #333; box-sizing: border-box; resize: none;"><?php echo htmlspecialchars($jsCode); ?></textarea>
                <button onclick="copyToClipboard(this)" class="btn btn-primary" style="position: absolute; top: 10px; right: 10px; padding: 6px 12px; font-size: 12px;">Copy</button>
            </div>
        </div>

        <!-- Option A: HTML Form -->
        <div class="card">
            <h2 style="margin-top: 0; display: flex; align-items: center; gap: 10px;"><i class="fab fa-html5" style="color:#e34f26;"></i> Pure HTML Code</h2>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">
                If your platform doesn't support scripts or you want full control over the design, use this raw HTML code. Note that if you add new fields later, you will need to copy this code again.
            </p>
            
            <?php 
                $htmlCode = "<form action=\"{$appUrl}/index.php?route=forms/capture&form={$form['id']}\" method=\"POST\">\n";
                foreach ($form['fields'] as $field) {
                    $req = $field['is_required'] ? "required" : "";
                    $htmlCode .= "  <div style=\"margin-bottom: 15px;\">\n";
                    $htmlCode .= "    <label>" . htmlspecialchars($field['label_text']) . ($field['is_required'] ? " *" : "") . "</label><br>\n";
                    $type = ($field['field_name'] === 'email') ? 'email' : 'text';
                    $htmlCode .= "    <input type=\"{$type}\" name=\"{$field['field_name']}\" {$req} style=\"width: 100%; padding: 8px;\">\n";
                    $htmlCode .= "  </div>\n";
                }
                $htmlCode .= "  <button type=\"submit\" style=\"background: {$form['theme_color']}; color: white; padding: 10px 20px; border: none; cursor: pointer;\">" . htmlspecialchars($form['button_text']) . "</button>\n";
                $htmlCode .= "</form>";
            ?>
            <div style="position: relative;">
                <textarea readonly style="width: 100%; height: 200px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; font-size: 13px; color: #333; box-sizing: border-box; resize: none;"><?php echo htmlspecialchars($htmlCode); ?></textarea>
                <button onclick="copyToClipboard(this)" class="btn btn-primary" style="position: absolute; top: 10px; right: 10px; padding: 6px 12px; font-size: 12px;">Copy</button>
            </div>
        </div>

    </div>

    <div style="flex: 1;">
        <div class="card" style="background: #f8f9fa; border: 1px solid #e9ecef;">
            <h3 style="margin-top: 0;">Live Preview</h3>
            <p style="font-size: 13px; color: #666; margin-bottom: 20px;">This is how your form will look with the JavaScript snippet.</p>
            
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <!-- Inject live preview -->
                <script src="index.php?route=forms/serveScript&id=<?php echo $form['id']; ?>"></script>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(button) {
    const textarea = button.previousElementSibling;
    textarea.select();
    document.execCommand('copy');
    
    const originalText = button.innerText;
    button.innerText = 'Copied!';
    setTimeout(() => {
        button.innerText = originalText;
    }, 2000);
}
</script>
