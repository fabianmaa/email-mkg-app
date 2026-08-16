        <h1><i class="fas fa-layer-group"></i> Create New Audience List</h1>
        
        <div class="card" style="max-width: 600px;">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Define a new group to segment your contacts and target your campaigns more effectively.</p>
            
            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">List Name <span style="color: red;">*</span></label>
                    <input type="text" name="name" placeholder="e.g. VIP Customers 2026" required 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Internal Description</label>
                    <textarea name="description" rows="4" placeholder="Describe the purpose of this list..." 
                              style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-family: inherit; resize: vertical;"></textarea>
                    <small style="color: #999; font-size: 11px;">This is only for your internal reference.</small>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-check"></i> Create List</button>
                    <a href="index.php?route=lists" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
