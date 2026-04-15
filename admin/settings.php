<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$success_message = "";
$error_message = "";

// Get admin info
$admin_info = $conn->query("SELECT * FROM admin WHERE id = '$admin_id'")->fetch_assoc();

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $update_query = "UPDATE admin SET name = '$name', email = '$email' WHERE id = '$admin_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Profile updated successfully!";
        // Refresh admin info
        $admin_info = $conn->query("SELECT * FROM admin WHERE id = '$admin_id'")->fetch_assoc();
    } else {
        $error_message = "Error updating profile: " . $conn->error;
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($current_password, $admin_info['password'])) {
        if ($new_password == $confirm_password) {
            if (strlen($new_password) >= 6) {
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_password = "UPDATE admin SET password = '$new_password_hash' WHERE id = '$admin_id'";
                
                if ($conn->query($update_password)) {
                    $success_message = "Password changed successfully!";
                } else {
                    $error_message = "Error changing password: " . $conn->error;
                }
            } else {
                $error_message = "New password must be at least 6 characters long!";
            }
        } else {
            $error_message = "New passwords do not match!";
        }
    } else {
        $error_message = "Current password is incorrect!";
    }
}

// Handle system settings update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_system'])) {
    $site_name = mysqli_real_escape_string($conn, $_POST['site_name']);
    $site_email = mysqli_real_escape_string($conn, $_POST['site_email']);
    $site_phone = mysqli_real_escape_string($conn, $_POST['site_phone']);
    $site_address = mysqli_real_escape_string($conn, $_POST['site_address']);
    $delivery_fee = (float)$_POST['delivery_fee'];
    $free_delivery_min = (float)$_POST['free_delivery_min'];
    
    // Check if settings table exists, if not create it
    $check_table = $conn->query("SHOW TABLES LIKE 'site_settings'");
    if($check_table->num_rows == 0) {
        $conn->query("CREATE TABLE site_settings (
            id INT PRIMARY KEY AUTO_INCREMENT,
            setting_key VARCHAR(100) UNIQUE,
            setting_value TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
    }
    
    // Update or insert settings
    $settings = [
        'site_name' => $site_name,
        'site_email' => $site_email,
        'site_phone' => $site_phone,
        'site_address' => $site_address,
        'delivery_fee' => $delivery_fee,
        'free_delivery_min' => $free_delivery_min
    ];
    
    foreach($settings as $key => $value) {
        $conn->query("INSERT INTO site_settings (setting_key, setting_value) 
                      VALUES ('$key', '$value') 
                      ON DUPLICATE KEY UPDATE setting_value = '$value'");
    }
    
    $success_message = "System settings updated successfully!";
}

// Load system settings
$system_settings = [];


// Set default values if not set
$site_name = $system_settings['site_name'] ?? 'Kekim E-commerce';
$site_email = $system_settings['site_email'] ?? 'jkimundi2001@gmail.com';
$site_phone = $system_settings['site_phone'] ?? '+254740226915';
$site_address = $system_settings['site_address'] ?? 'Nairobi, Kenya';
$delivery_fee = $system_settings['delivery_fee'] ?? 50;
$free_delivery_min = $system_settings['free_delivery_min'] ?? 1000;
?>

<style>
.settings-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.settings-section {
    background: white;
    border-radius: 10px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.section-title {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: all 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
    transform: translateY(-2px);
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-info {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.info-text {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}

.password-requirements {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    margin-top: 10px;
    font-size: 12px;
}

.password-requirements ul {
    margin: 5px 0 0 20px;
    padding: 0;
}

.two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

@media (max-width: 768px) {
    .form-row, .two-columns {
        grid-template-columns: 1fr;
    }
    
    .settings-section {
        padding: 20px;
    }
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.divider {
    height: 1px;
    background: #e0e0e0;
    margin: 20px 0;
}
</style>

<div class="settings-container">
    
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Admin Profile Settings -->
    <div class="settings-section">
        <div class="section-title">👤 Admin Profile</div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($admin_info['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($admin_info['email']); ?>" required>
                <div class="info-text">This email will be used for notifications and password recovery</div>
            </div>
            
            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
    
    <!-- Change Password -->
    <div class="settings-section">
        <div class="section-title">🔒 Change Password</div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" id="new_password" required>
                    <div class="password-requirements">
                        <strong>Password requirements:</strong>
                        <ul>
                            <li>Minimum 6 characters</li>
                            <li>At least one uppercase letter</li>
                            <li>At least one number</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
                    <div class="info-text" id="password_match"></div>
                </div>
            </div>
            
            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
    
    <!-- System Settings -->
    <div class="settings-section">
        <div class="section-title">⚙️ System Settings</div>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Site Name</label>
                <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($site_name); ?>">
                <div class="info-text">This appears in browser tabs and email notifications</div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Support Email</label>
                    <input type="email" name="site_email" class="form-control" value="<?php echo htmlspecialchars($site_email); ?>">
                </div>
                
                <div class="form-group">
                    <label>Support Phone</label>
                    <input type="text" name="site_phone" class="form-control" value="<?php echo htmlspecialchars($site_phone); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Business Address</label>
                <textarea name="site_address" class="form-control" rows="3"><?php echo htmlspecialchars($site_address); ?></textarea>
            </div>
            
            <div class="divider"></div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Default Delivery Fee (KES)</label>
                    <input type="number" name="delivery_fee" class="form-control" value="<?php echo $delivery_fee; ?>" step="0.01">
                    <div class="info-text">Default delivery fee for all vendors</div>
                </div>
                
                <div class="form-group">
                    <label>Free Delivery Minimum (KES)</label>
                    <input type="number" name="free_delivery_min" class="form-control" value="<?php echo $free_delivery_min; ?>" step="0.01">
                    <div class="info-text">Orders above this amount get free delivery</div>
                </div>
            </div>
            
            <button type="submit" name="update_system" class="btn btn-primary">Save System Settings</button>
        </form>
    </div>
    
    <!-- Database Management -->
    <div class="settings-section">
        <div class="section-title">💾 Database Management</div>
        
        <div class="two-columns">
            <div>
                <h4>Backup Database</h4>
                <p>Create a backup of your entire database for safety.</p>
                <button onclick="backupDatabase()" class="btn btn-success">Create Backup</button>
            </div>
            
            <div>
                <h4>Clear Cache</h4>
                <p>Clear system cache to free up space and refresh data.</p>
                <button onclick="clearCache()" class="btn btn-warning" style="background: #ffc107; color: #333;">Clear Cache</button>
            </div>
        </div>
    </div>
    
    <!-- System Information -->
    <div class="settings-section">
        <div class="section-title">ℹ️ System Information</div>
        
        <div class="two-columns">
            <div>
                <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                <p><strong>MySQL Version:</strong> <?php echo $conn->server_info; ?></p>
                <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            </div>
            <div>
                <p><strong>Upload Max Size:</strong> <?php echo ini_get('upload_max_filesize'); ?></p>
                <p><strong>Post Max Size:</strong> <?php echo ini_get('post_max_size'); ?></p>
                <p><strong>Memory Limit:</strong> <?php echo ini_get('memory_limit'); ?></p>
            </div>
        </div>
        
        <div class="alert alert-info" style="margin-top: 20px;">
            <strong>📊 Database Statistics:</strong><br>
            <?php
            $tables = $conn->query("SHOW TABLES");
            $total_tables = $tables->num_rows;
            
            $total_records = 0;
            while($table = $tables->fetch_array()) {
                $count = $conn->query("SELECT COUNT(*) as count FROM " . $table[0])->fetch_assoc()['count'];
                $total_records += $count;
            }
            ?>
            Total Tables: <?php echo $total_tables; ?> | Total Records: <?php echo number_format($total_records); ?>
        </div>
    </div>
    
</div>

<script>
// Password match validation
document.getElementById('confirm_password')?.addEventListener('keyup', function() {
    const newPass = document.getElementById('new_password').value;
    const confirmPass = this.value;
    const matchMsg = document.getElementById('password_match');
    
    if(newPass === confirmPass && newPass !== '') {
        matchMsg.innerHTML = '✓ Passwords match';
        matchMsg.style.color = 'green';
    } else if(confirmPass !== '') {
        matchMsg.innerHTML = '✗ Passwords do not match';
        matchMsg.style.color = 'red';
    } else {
        matchMsg.innerHTML = '';
    }
});

// Password strength indicator
document.getElementById('new_password')?.addEventListener('keyup', function() {
    const password = this.value;
    const strength = getPasswordStrength(password);
    const strengthMsg = document.createElement('div');
    
    let existingMsg = document.querySelector('.password-strength');
    if(existingMsg) existingMsg.remove();
    
    if(password.length > 0) {
        strengthMsg.className = 'password-strength info-text';
        strengthMsg.style.marginTop = '5px';
        strengthMsg.style.padding = '5px';
        strengthMsg.style.borderRadius = '3px';
        
        if(strength === 'weak') {
            strengthMsg.innerHTML = '⚠️ Weak password';
            strengthMsg.style.background = '#f8d7da';
            strengthMsg.style.color = '#721c24';
        } else if(strength === 'medium') {
            strengthMsg.innerHTML = '⚠️ Medium password - add numbers and uppercase letters';
            strengthMsg.style.background = '#fff3cd';
            strengthMsg.style.color = '#856404';
        } else {
            strengthMsg.innerHTML = '✓ Strong password';
            strengthMsg.style.background = '#d4edda';
            strengthMsg.style.color = '#155724';
        }
        
        this.parentNode.appendChild(strengthMsg);
    }
});

function getPasswordStrength(password) {
    let strength = 0;
    if(password.length >= 6) strength++;
    if(password.match(/[A-Z]/)) strength++;
    if(password.match(/[0-9]/)) strength++;
    
    if(strength >= 3) return 'strong';
    if(strength >= 2) return 'medium';
    return 'weak';
}

// Database backup function
function backupDatabase() {
    if(confirm('Create a database backup? This may take a few seconds.')) {
        window.location.href = 'backup_database.php';
    }
}

// Clear cache function
function clearCache() {
    if(confirm('Clear system cache? This will refresh all cached data.')) {
        fetch('clear_cache.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Cache cleared successfully!');
                location.reload();
            } else {
                alert('Error clearing cache');
            }
        });
    }
}
</script>

<?php include("../includes/footer.php"); ?>