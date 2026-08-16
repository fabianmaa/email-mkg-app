<?php require ROOT_PATH . '/views/layout/header.php'; ?>

<div class="header">
    <div class="header-content">
        <h1>Create Custom Field</h1>
        <p>Define a new attribute to store on your contacts.</p>
    </div>
</div>

<div class="card" style="max-width: 600px;">
    <form action="index.php?route=customFields/store" method="POST">
        <div class="form-group">
            <label for="label">Field Label *</label>
            <input type="text" id="label" name="label" required placeholder="e.g. Birthday, Shoe Size, Industry">
            <small style="color: #64748b; margin-top: 4px; display: block;">This is the name users will see.</small>
        </div>

        <div class="form-group">
            <label for="type">Field Type *</label>
            <select id="type" name="type" required>
                <option value="text">Text (Short string)</option>
                <option value="number">Number</option>
                <option value="date">Date</option>
                <option value="boolean">Boolean (Yes/No)</option>
            </select>
        </div>

        <div style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary">Create Field</button>
            <a href="index.php?route=customFields" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
        </div>
    </form>
</div>

<?php require ROOT_PATH . '/views/layout/footer.php'; ?>
