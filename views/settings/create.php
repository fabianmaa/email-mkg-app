        <h1><i class="fas fa-server"></i> SMTP Configuration</h1>
        
        <div class="card" style="max-width: 700px;">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 25px;">Configure your outbound email server credentials. This is required for sending campaigns and verification emails.</p>
            
            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Friendly Name <span style="color: red;">*</span></label>
                    <input type="text" name="name" value="Primary SMTP" required 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">SMTP Host <span style="color: red;">*</span></label>
                        <input type="text" name="host" placeholder="smtp.provider.com" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Port <span style="color: red;">*</span></label>
                        <input type="number" name="port" value="587" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Encryption Protocol</label>
                    <div style="display: flex; gap: 15px;">
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="tls" checked> TLS
                        </label>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="ssl"> SSL
                        </label>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="none"> None
                        </label>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-user"></i> Username</label>
                        <input type="text" name="username" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-key"></i> Password</label>
                        <input type="password" name="password" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">From Email Address <span style="color: red;">*</span></label>
                        <input type="email" name="from_email" placeholder="support@domain.com" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Sender Name</label>
                        <input type="text" name="from_name" value="Email Marketing App" 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-save"></i> Save Configuration</button>
                    <a href="index.php?route=settings" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
