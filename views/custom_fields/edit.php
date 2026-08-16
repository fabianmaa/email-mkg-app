<?php require ROOT_PATH . '/views/layout/header.php'; ?>

<div class="header">
    <div class="header-content">
        <h1>Edit Custom Field</h1>
        <p>Modify the label or type of your custom field.</p>
    </div>
</div>

<div class="card" style="max-width: 600px;">
    <form action="index.php?route=customFields/update" method="POST">
        <input type="hidden" name="id" value="<?php echo $field['id']; ?>">
        
        <div class="form-group">
            <label>Internal Tag (Read-only)</label>
            <input type="text" value="{{<?php echo htmlspecialchars($field['name']); ?>}}" disabled style="background-color: #f8fafc; color: #64748b;">
            <small style="color: #64748b; margin-top: 4px; display: block;">The internal name cannot be changed once created.</small>
        </div>

        <div class="form-group">
            <label for="label">Field Label *</label>
            <input type="text" id="label" name="label" required value="<?php echo htmlspecialchars($field['label']); ?>">
        </div>

        <div class="form-group">
            <label for="type">Field Type *</label>
            <select id="type" name="type" required>
                <option value="text" <?php echo $field['type'] === 'text' ? 'selected' : ''; ?>>Text (Short string)</option>
                <option value="number" <?php echo $field['type'] === 'number' ? 'selected' : ''; ?>>Number</option>
                <option value="date" <?php echo $field['type'] === 'date' ? 'selected' : ''; ?>>Date</option>
                <option value="boolean" <?php echo $field['type'] === 'boolean' ? 'selected' : ''; ?>>Boolean (Yes/No)</option>
            </select>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="index.php?route=customFields" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
        </div>
    </form>
</div>

<?php require ROOT_PATH . '/views/layout/footer.php'; ?>
