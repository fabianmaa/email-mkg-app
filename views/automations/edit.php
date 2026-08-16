<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1><i class="fas fa-magic"></i> Edit Automation Flow</h1>
    <a href="index.php?route=automations" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Automations</a>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto; padding: 35px;">
    <form action="index.php?route=automations/update" method="POST" id="automationForm">
        <input type="hidden" name="id" value="<?php echo $automation['id']; ?>">
        
        <!-- 1. Name -->
        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px;">Automation Sequence Name <span style="color: red;">*</span></label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($automation['name']); ?>" required placeholder="e.g., Customer Onboarding Sequence" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit;">
            <small style="color: #64748b; font-size: 11px;">A descriptive name used internally to identify this sequence.</small>
        </div>

        <!-- 2. Trigger Type -->
        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-bolt" style="color: #6366f1;"></i> Trigger Event</label>
            <select name="trigger_type" id="trigger_type" onchange="switchTriggerInputs()" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white; font-family: inherit;">
                <option value="">-- Select trigger event --</option>
                <option value="list_join" <?php echo ($automation['trigger_type'] === 'list_join') ? 'selected' : ''; ?>>Contact Joins an Email List</option>
                <option value="form_submit" <?php echo ($automation['trigger_type'] === 'form_submit') ? 'selected' : ''; ?>>Contact Submits a Capture Form</option>
                <option value="tag_added" <?php echo ($automation['trigger_type'] === 'tag_added') ? 'selected' : ''; ?>>Contact Gets Tagged</option>
            </select>
        </div>

        <!-- 3. Trigger Value Dynamic Container -->
        <div id="trigger-value-container" style="margin-bottom: 30px; display: none; background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 8px;">
            <!-- Dynamically populated via JS -->
        </div>

        <!-- 4. Drip Sequence Steps Timeline -->
        <div style="margin-bottom: 35px;">
            <label style="display: block; font-weight: bold; margin-bottom: 15px;"><i class="fas fa-route" style="color: #10b981;"></i> Drip Sequence Steps</label>
            
            <!-- Timeline Container -->
            <div id="timeline-wrapper" style="position: relative; padding-left: 30px; margin-bottom: 20px;">
                <!-- Vertical Line -->
                <div style="position: absolute; left: 10px; top: 15px; bottom: 15px; width: 2px; background: repeating-linear-gradient(to bottom, #cbd5e1 0px, #cbd5e1 4px, transparent 4px, transparent 8px);"></div>
                
                <!-- Steps Target -->
                <div id="steps-list"></div>
            </div>

            <!-- Add Step Button -->
            <button type="button" class="btn btn-outline" onclick="addStep()" style="background: white; border-color: #6366f1; color: #4f46e5; font-weight: bold; padding: 10px 18px;">
                <i class="fas fa-plus"></i> Add Step to Sequence
            </button>
        </div>

        <!-- Hidden Steps inputs container -->
        <div id="hidden-inputs-container"></div>

        <!-- 5. Status -->
        <div style="margin-bottom: 35px; border-top: 1px solid #e2e8f0; padding-top: 25px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px;">Sequence Status</label>
            <select name="status" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; background: white; font-family: inherit;">
                <option value="active" <?php echo ($automation['status'] === 'active') ? 'selected' : ''; ?>>Active (Emails will trigger immediately upon event)</option>
                <option value="inactive" <?php echo ($automation['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive / Paused (Will not queue any actions)</option>
            </select>
        </div>

        <!-- Submit -->
        <div style="display: flex; gap: 15px; border-top: 1px solid #eee; padding-top: 25px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-save"></i> Save Changes</button>
            <a href="index.php?route=automations" class="btn btn-outline" style="justify-content: center; padding: 14px; background: white;">Cancel</a>
        </div>

    </form>
</div>

<!-- Raw template options (stored for dynamic cloning) -->
<div id="template-options-source" style="display:none;">
    <option value="">-- Choose template --</option>
    <?php foreach ($templates as $t): ?>
        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
    <?php endforeach; ?>
</div>

<!-- Raw selections storage for JS triggers -->
<div id="selection-source-lists" style="display:none;">
    <label style="display: block; font-weight: bold; margin-bottom: 8px;">Select target list:</label>
    <select name="trigger_list_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; background: white; font-family: inherit;">
        <?php foreach ($lists as $l): ?>
            <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['name']); ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div id="selection-source-forms" style="display:none;">
    <label style="display: block; font-weight: bold; margin-bottom: 8px;">Select capture form:</label>
    <select name="trigger_form_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; background: white; font-family: inherit;">
        <?php foreach ($forms as $f): ?>
            <option value="<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['name']); ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div id="selection-source-tags" style="display:none;">
    <label style="display: block; font-weight: bold; margin-bottom: 8px;">Select tag / label:</label>
    <select name="trigger_tag_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; background: white; font-family: inherit;">
        <?php foreach ($tags as $t): ?>
            <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['name']); ?></option>
        <?php endforeach; ?>
    </select>
</div>

<script>
// Load pre-populated steps from PHP
let steps = <?php echo json_encode($steps); ?>;

// Normalize structure in case it's empty
if (steps.length === 0) {
    steps = [{ template_id: '', delay_value: 0, delay_unit: 'minutes' }];
}

function renderSteps() {
    const list = document.getElementById('steps-list');
    list.innerHTML = '';

    steps.forEach((step, idx) => {
        const stepNum = idx + 1;
        
        // HTML templates source
        const optionsHtml = document.getElementById('template-options-source').innerHTML;

        const card = document.createElement('div');
        card.className = 'card-step';
        card.style = `
            position: relative;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        `;

        card.innerHTML = `
            <!-- Step Bullet on timeline -->
            <div style="
                position: absolute;
                left: -26px;
                top: 24px;
                width: 12px;
                height: 12px;
                background: #6366f1;
                border: 3px solid #ffffff;
                border-radius: 50%;
                box-shadow: 0 0 0 2px #6366f1;
            "></div>

            <!-- Card Header -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <span style="font-weight: 800; color: #1e3a8a; font-size: 14px;">PASO ${stepNum}</span>
                ${steps.length > 1 ? `
                    <button type="button" onclick="removeStep(${idx})" style="background: none; border: none; color: #ef4444; font-size: 13px; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-trash-alt"></i> Remove
                    </button>
                ` : ''}
            </div>

            <!-- Inputs Grid -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: bold; color: #64748b; margin-bottom: 6px;">Select Email Template *</label>
                    <select onchange="updateStepField(${idx}, 'template_id', this.value)" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; background: white; font-family: inherit; font-size:13px;">
                        ${optionsHtml}
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: bold; color: #64748b; margin-bottom: 6px;">Wait Delay Duration</label>
                    <div style="display: flex; gap: 8px;">
                        <input type="number" min="0" value="${step.delay_value}" oninput="updateStepField(${idx}, 'delay_value', this.value)" style="width: 80px; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; font-size:13px; font-family: inherit;">
                        <select onchange="updateStepField(${idx}, 'delay_unit', this.value)" style="flex: 1; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; background: white; font-family: inherit; font-size:13px;">
                            <option value="minutes" ${step.delay_unit === 'minutes' ? 'selected' : ''}>Minutes</option>
                            <option value="hours" ${step.delay_unit === 'hours' ? 'selected' : ''}>Hours</option>
                            <option value="days" ${step.delay_unit === 'days' ? 'selected' : ''}>Days</option>
                        </select>
                    </div>
                </div>
            </div>
        `;

        // Pre-select template
        const select = card.querySelector('select[required]');
        if (select) select.value = step.template_id;

        list.appendChild(card);
    });

    // Re-generate hidden inputs to submit to PHP
    const hiddenContainer = document.getElementById('hidden-inputs-container');
    hiddenContainer.innerHTML = '';
    steps.forEach((step, idx) => {
        hiddenContainer.innerHTML += `
            <input type="hidden" name="steps[${idx}][template_id]" value="${step.template_id}">
            <input type="hidden" name="steps[${idx}][delay_value]" value="${step.delay_value}">
            <input type="hidden" name="steps[${idx}][delay_unit]" value="${step.delay_unit}">
        `;
    });
}

function addStep() {
    steps.push({ template_id: '', delay_value: 0, delay_unit: 'days' });
    renderSteps();
}

function removeStep(idx) {
    if (steps.length > 1) {
        steps.splice(idx, 1);
        renderSteps();
    }
}

function updateStepField(idx, field, value) {
    steps[idx][field] = value;
    
    // Re-sync hidden fields
    const hiddenContainer = document.getElementById('hidden-inputs-container');
    hiddenContainer.innerHTML = '';
    steps.forEach((step, sIdx) => {
        hiddenContainer.innerHTML += `
            <input type="hidden" name="steps[${sIdx}][template_id]" value="${step.template_id}">
            <input type="hidden" name="steps[${sIdx}][delay_value]" value="${step.delay_value}">
            <input type="hidden" name="steps[${sIdx}][delay_unit]" value="${step.delay_unit}">
        `;
    });
}

function switchTriggerInputs(savedValue = null) {
    const triggerType = document.getElementById('trigger_type').value;
    const container = document.getElementById('trigger-value-container');

    if (!triggerType) {
        container.style.display = 'none';
        container.innerHTML = '';
        return;
    }

    container.style.display = 'block';

    if (triggerType === 'list_join') {
        container.innerHTML = document.getElementById('selection-source-lists').innerHTML;
        if (savedValue) container.querySelector('select').value = savedValue;
    } else if (triggerType === 'form_submit') {
        container.innerHTML = document.getElementById('selection-source-forms').innerHTML;
        if (savedValue) container.querySelector('select').value = savedValue;
    } else if (triggerType === 'tag_added') {
        container.innerHTML = document.getElementById('selection-source-tags').innerHTML;
        if (savedValue) container.querySelector('select').value = savedValue;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    switchTriggerInputs(<?php echo json_encode($automation['trigger_value']); ?>);
    renderSteps();
});
</script>
