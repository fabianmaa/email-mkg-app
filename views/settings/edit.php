        <h1><i class="fas fa-edit"></i> Edit SMTP Configuration</h1>
        
        <div class="card" style="max-width: 700px;">
            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Friendly Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($server['name']); ?>" required 
                           style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                </div>

                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">SMTP Host</label>
                        <input type="text" name="host" value="<?php echo htmlspecialchars($server['host']); ?>" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Port</label>
                        <input type="number" name="port" value="<?php echo $server['port']; ?>" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Encryption Protocol</label>
                    <div style="display: flex; gap: 15px;">
                        <?php $enc = $server['encryption']; ?>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="tls" <?php echo $enc === 'tls' ? 'checked' : ''; ?>> TLS
                        </label>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="ssl" <?php echo $enc === 'ssl' ? 'checked' : ''; ?>> SSL
                        </label>
                        <label style="flex: 1; border: 1px solid #ddd; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 14px;">
                            <input type="radio" name="encryption" value="none" <?php echo $enc === 'none' ? 'checked' : ''; ?>> None
                        </label>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-user"></i> Username</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($server['username']); ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;"><i class="fas fa-key"></i> Password</label>
                        <input type="password" name="password" value="<?php echo htmlspecialchars($server['password']); ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">From Email Address</label>
                        <input type="email" name="from_email" value="<?php echo htmlspecialchars($server['from_email']); ?>" required 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px;">Sender Name</label>
                        <input type="text" name="from_name" value="<?php echo htmlspecialchars($server['from_name']); ?>" 
                               style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px;">
                        <input type="checkbox" name="is_default" <?php echo $server['is_default'] ? 'checked' : ''; ?>> Set as Primary SMTP Server
                    </label>
                </div>

                <div style="display: flex; align-items: center; gap: 20px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 14px;"><i class="fas fa-save"></i> Update Settings</button>
                    <a href="index.php?route=settings" style="color: var(--text-muted); text-decoration: none; font-size: 14px;"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
