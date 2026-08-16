<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-edit"></i> Edit Segment</h1>
    <a href="index.php?route=segments" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Segments</a>
</div>

<form id="segmentForm" action="index.php?route=segments/update" method="POST">
    <input type="hidden" name="id" value="<?php echo $segment['id']; ?>">
    
    <div style="display: flex; gap: 30px;">
        
        <!-- Left Side: Builder Form -->
        <div style="flex: 2;">
            <div class="card" style="margin: 0; padding: 30px;">
                <h3 style="margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Segment Details</h3>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 8px;">Segment Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($segment['name']); ?>" required placeholder="e.g., Active VIPs in Colombia" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; margin-bottom: 8px;">Parent List (Optional)</label>
                    <select name="list_id" id="list_id" onchange="triggerPreview()" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white;">
                        <option value="">-- Global (All Contacts) --</option>
                        <?php foreach ($lists as $l): ?>
                            <option value="<?php echo $l['id']; ?>" <?php echo $segment['list_id'] == $l['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($l['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 15px;">
                    <span style="font-weight: bold; color: #475569;">Match Type:</span>
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 6px; margin: 0;">
                        <input type="radio" name="match_type" value="all" <?php echo $segment['match_type'] === 'all' ? 'checked' : ''; ?> onchange="triggerPreview()" style="margin:0;">
                        <strong>All rules (AND)</strong>
                    </label>
                    <label style="cursor: pointer; display: flex; align-items: center; gap: 6px; margin: 0;">
                        <input type="radio" name="match_type" value="any" <?php echo $segment['match_type'] === 'any' ? 'checked' : ''; ?> onchange="triggerPreview()" style="margin:0;">
                        <strong>Any rule (OR)</strong>
                    </label>
                </div>

                <h3 style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Rules Builder</h3>
                <div id="rules-container">
                    <!-- Dynamic rules inserted here -->
                </div>

                <button type="button" onclick="addRuleRow()" class="btn btn-outline" style="margin-top: 15px; background: white;"><i class="fas fa-plus"></i> Add Criteria / Rule</button>
                
                <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <button type="button" onclick="triggerPreview()" class="btn btn-outline" style="background: white; border-color: var(--primary); color: var(--primary);"><i class="fas fa-sync-alt"></i> Refresh Live Preview</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 24px;"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </div>
        </div>

        <!-- Right Side: Live Preview Panel -->
        <div style="flex: 1.2;">
            <div class="card" style="margin: 0; padding: 25px; background: #f8fafc; border: 1px solid #e2e8f0; position: sticky; top: 20px;">
                <h3 style="margin-top: 0; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="fas fa-users-viewfinder" style="color: var(--primary);"></i> Live Preview</span>
                    <span id="preview-count" class="status-pill" style="background: var(--primary); color: white; font-weight: bold;">0 matched</span>
                </h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">Contacts matching criteria in real-time (max 50 shown).</p>
                
                <div id="preview-container" style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; min-height: 200px; max-height: 500px; overflow-y: auto;">
                    <p style="color: #999; text-align: center; margin-top: 50px;">Calculating preview...</p>
                </div>
            </div>
        </div>

    </div>
</form>

<script>
// Available fields definitions passed from PHP
const availableFields = {
    'email': { label: 'Email', type: 'text' },
    'first_name': { label: 'First Name', type: 'text' },
    'last_name': { label: 'Last Name', type: 'text' },
    'phone': { label: 'Phone', type: 'text' },
    'company': { label: 'Company', type: 'text' },
    'job_title': { label: 'Job Title', type: 'text' },
    'country': { label: 'Country', type: 'select', options: <?php echo json_encode(\App\Helpers\Countries::getList()); ?> },
    'city': { label: 'City', type: 'text' },
    'status': { label: 'Status', type: 'select', options: {'active': 'Active', 'unsubscribed': 'Unsubscribed', 'pending': 'Pending'} },
    'tags': { label: 'Tag / Label', type: 'select', options: <?php 
        $tagOptions = [];
        foreach ($tags as $t) {
            $tagOptions[$t['id']] = $t['name'];
        }
        echo json_encode($tagOptions);
    ?> },
    <?php foreach ($customFields as $cf): ?>
    '<?php echo $cf['name']; ?>': { 
        label: '<?php echo htmlspecialchars($cf['label']); ?> (Custom)', 
        type: '<?php echo $cf['type']; ?>'
        <?php if ($cf['type'] === 'boolean'): ?>
        , options: {'1': 'Yes', '0': 'No'}
        <?php endif; ?>
    },
    <?php endforeach; ?>
};

let ruleIndex = 0;

// Add a new rule row (savedData may contain field_name, operator, value)
function addRuleRow(savedData = null) {
    const container = document.getElementById('rules-container');
    const index = ruleIndex++;

    const row = document.createElement('div');
    row.id = `rule-row-${index}`;
    row.className = 'rule-row';
    row.style = 'display: flex; gap: 10px; align-items: center; margin-bottom: 12px; background: #fff; padding: 10px; border-radius: 6px; border: 1px solid #edf2f7;';

    // 1. Field Dropdown
    let fieldSelect = `<select name="rules[${index}][field_name]" onchange="onFieldChange(${index})" style="flex: 1.2; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; background: white;">`;
    fieldSelect += '<option value="">-- Choose Field --</option>';
    for (const key in availableFields) {
        fieldSelect += `<option value="${key}">${availableFields[key].label}</option>`;
    }
    fieldSelect += '</select>';

    // 2. Operator Dropdown (populated dynamically onFieldChange)
    const operatorSelect = `<select name="rules[${index}][operator]" id="operator-${index}" onchange="triggerPreview()" style="flex: 1; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; background: white;"></select>`;

    // 3. Value Field Container
    const valueContainer = `<div id="value-container-${index}" style="flex: 1.5; display: flex; align-items: center;"></div>`;

    // 4. Delete Button
    const deleteBtn = `<button type="button" onclick="removeRuleRow(${index})" style="background: none; border: none; color: #e53e3e; cursor: pointer; font-size: 16px; padding: 5px;"><i class="fas fa-trash"></i></button>`;

    row.innerHTML = fieldSelect + operatorSelect + valueContainer + deleteBtn;
    container.appendChild(row);

    if (savedData) {
        row.querySelector(`select[name="rules[${index}][field_name]"]`).value = savedData.field_name;
        onFieldChange(index, savedData);
    } else {
        onFieldChange(index);
    }
}

// Remove rule row
function removeRuleRow(index) {
    const row = document.getElementById(`rule-row-${index}`);
    if (row) {
        row.remove();
        triggerPreview();
    }
}

// Handles field selection changes
function onFieldChange(index, savedData = null) {
    const row = document.getElementById(`rule-row-${index}`);
    const fieldSelect = row.querySelector(`select[name="rules[${index}][field_name]"]`);
    const fieldName = fieldSelect.value;

    const opSelect = document.getElementById(`operator-${index}`);
    const valContainer = document.getElementById(`value-container-${index}`);

    if (!fieldName) {
        opSelect.innerHTML = '';
        valContainer.innerHTML = '';
        return;
    }

    const fieldConfig = availableFields[fieldName];
    const type = fieldConfig.type;

    // Populate operators based on type
    let operators = [];
    if (type === 'text') {
        operators = [
            { v: 'equals', l: 'Equals' },
            { v: 'not_equals', l: 'Does Not Equal' },
            { v: 'contains', l: 'Contains' },
            { v: 'not_contains', l: 'Does Not Contain' },
            { v: 'starts_with', l: 'Starts With' },
            { v: 'ends_with', l: 'Ends With' },
            { v: 'is_empty', l: 'Is Empty' },
            { v: 'is_not_empty', l: 'Is Not Empty' }
        ];
    } else if (type === 'number' || type === 'date') {
        operators = [
            { v: 'equals', l: 'Equals' },
            { v: 'not_equals', l: 'Does Not Equal' },
            { v: 'greater_than', l: 'Greater Than' },
            { v: 'less_than', l: 'Less Than' },
            { v: 'is_empty', l: 'Is Empty' },
            { v: 'is_not_empty', l: 'Is Not Set' }
        ];
    } else if (type === 'select' || type === 'boolean') {
        operators = [
            { v: 'equals', l: 'Equals' },
            { v: 'not_equals', l: 'Does Not Equal' }
        ];
    }

    opSelect.innerHTML = operators.map(op => `<option value="${op.v}">${op.l}</option>`).join('');

    if (savedData) {
        opSelect.value = savedData.operator;
    }

    // Populate values
    renderValueInput(index, fieldConfig, savedData);
}

// Renders the correct type of value input
function renderValueInput(index, config, savedData = null) {
    const container = document.getElementById(`value-container-${index}`);
    const opSelect = document.getElementById(`operator-${index}`);

    // If operator is 'is_empty' or 'is_not_empty', we do not need value input
    if (opSelect.value === 'is_empty' || opSelect.value === 'is_not_empty') {
        container.innerHTML = '<input type="hidden" name="rules['+index+'][value]" value="">';
        return;
    }

    const type = config.type;
    const nameAttr = `rules[${index}][value]`;
    const val = savedData ? savedData.value : '';

    opSelect.onchange = function() {
        renderValueInput(index, config, savedData);
        triggerPreview();
    };

    if (opSelect.value === 'is_empty' || opSelect.value === 'is_not_empty') {
        container.innerHTML = '<input type="hidden" name="'+nameAttr+'" value="">';
        return;
    }

    if (type === 'select' || (config.options)) {
        let optionsHtml = `<select name="${nameAttr}" onchange="triggerPreview()" style="width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; background: white;">`;
        for (const optKey in config.options) {
            optionsHtml += `<option value="${optKey}" ${optKey == val ? 'selected' : ''}>${config.options[optKey]}</option>`;
        }
        optionsHtml += '</select>';
        container.innerHTML = optionsHtml;
    } else if (type === 'date') {
        container.innerHTML = `<input type="date" name="${nameAttr}" value="${val}" onchange="triggerPreview()" style="width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box;">`;
    } else if (type === 'number') {
        container.innerHTML = `<input type="number" name="${nameAttr}" value="${val}" onkeyup="triggerPreview()" onchange="triggerPreview()" placeholder="Value" style="width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box;">`;
    } else {
        container.innerHTML = `<input type="text" name="${nameAttr}" value="${val}" onkeyup="triggerPreview()" placeholder="Value" style="width: 100%; padding: 8px; border: 1px solid #cbd5e0; border-radius: 6px; box-sizing: border-box;">`;
    }
}

// Trigger live AJAX preview
let previewTimeout = null;
function triggerPreview() {
    clearTimeout(previewTimeout);
    previewTimeout = setTimeout(() => {
        const form = document.getElementById('segmentForm');
        const formData = new FormData(form);

        fetch('index.php?route=segments/preview', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                console.error(data.error);
                return;
            }
            document.getElementById('preview-count').innerText = `${data.count} matched`;
            document.getElementById('preview-container').innerHTML = data.html;
        })
        .catch(err => {
            console.error('Error fetching preview:', err);
        });
    }, 400);
}

// Initialize with saved rules
document.addEventListener('DOMContentLoaded', () => {
    const savedRules = <?php echo json_encode($rules); ?>;
    if (savedRules && savedRules.length > 0) {
        savedRules.forEach(rule => addRuleRow(rule));
    } else {
        addRuleRow();
    }
    triggerPreview();
});
</script>
