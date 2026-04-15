<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$success_message = "";
$error_message = "";

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Update query
    $update_query = "UPDATE vendors SET 
                     shop_name = '$shop_name',
                     phone = '$phone',
                     email = '$email',
                     location = '$location',
                     latitude = '$latitude',
                     longitude = '$longitude',
                     description = '$description'
                     WHERE id = '$vendor_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Profile updated successfully!";
    } else {
        $error_message = "Error updating profile: " . $conn->error;
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Get current password hash
    $password_query = "SELECT password FROM vendors WHERE id = '$vendor_id'";
    $result = $conn->query($password_query);
    $vendor_data = $result->fetch_assoc();
    
    if (password_verify($current_password, $vendor_data['password'])) {
        if ($new_password == $confirm_password) {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_password = "UPDATE vendors SET password = '$new_password_hash' WHERE id = '$vendor_id'";
            
            if ($conn->query($update_password)) {
                $success_message = "Password changed successfully!";
            } else {
                $error_message = "Error changing password: " . $conn->error;
            }
        } else {
            $error_message = "New passwords do not match!";
        }
    } else {
        $error_message = "Current password is incorrect!";
    }
}

// Get vendor data
$vendor_query = "SELECT * FROM vendors WHERE id = '$vendor_id'";
$vendor_result = $conn->query($vendor_query);
$vendor = $vendor_result->fetch_assoc();

// Get store statistics
$product_count = $conn->query("SELECT COUNT(*) as total FROM products WHERE vendor_id = '$vendor_id'")->fetch_assoc()['total'];
$order_count = $conn->query("SELECT COUNT(*) as total FROM orders WHERE vendor_id = '$vendor_id'")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(total) as revenue FROM orders WHERE vendor_id = '$vendor_id' AND status = 'delivered'")->fetch_assoc()['revenue'];

?>

<style>
.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px;
    border-radius: 15px;
    margin-bottom: 30px;
    text-align: center;
}

.profile-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    color: #667eea;
}

.stat-label {
    color: #666;
    margin-top: 10px;
}

.profile-form-container {
    background: white;
    border-radius: 10px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.shop-logo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    margin-bottom: 20px;
}

.info-text {
    font-size: 14px;
    color: #666;
    margin-top: 5px;
}

.coordinates-info {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    font-size: 12px;
    color: #666;
}

.rating-stars {
    color: #ffc107;
    font-size: 20px;
}
</style>

<div class="profile-container">
    
    <!-- Success/Error Messages -->
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="shop-logo">
            🏪
        </div>
        <h1><?php echo htmlspecialchars($vendor['shop_name']); ?></h1>
        <p>Member since <?php echo date('F Y', strtotime($vendor['created_at'])); ?></p>
    </div>
    
    <!-- Statistics -->
    <div class="profile-stats">
        <div class="stat-box">
            <div class="stat-number"><?php echo $product_count; ?></div>
            <div class="stat-label">Total Products</div>
        </div>
        <div class="stat-box">
            <div class="stat-number"><?php echo $order_count; ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">KES <?php echo number_format($total_revenue ?? 0, 0); ?></div>
            <div class="stat-label">Total Revenue</div>
        </div>
        <div class="stat-box">
        
        </div>
    </div>
    
    <!-- Profile Information Form -->
    <div class="profile-form-container">
        <h2 style="color:green;">Store Information</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label>Shop Name *</label>
                <input type="text" name="shop_name" class="form-control" value="<?php echo htmlspecialchars($vendor['shop_name']); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($vendor['phone']); ?>" required>
                    <div class="info-text">Format: 254700000000</div>
                </div>
                
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($vendor['email']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Store Location *</label>
                <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($vendor['location'] ?? ''); ?>" placeholder="e.g., Westlands, Nairobi">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="<?php echo htmlspecialchars($vendor['latitude'] ?? ''); ?>" placeholder="-1.286389">
                    <div class="info-text">Get coordinates from <a href="https://www.latlong.net/" target="_blank">latlong.net</a></div>
                </div>
                
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="<?php echo htmlspecialchars($vendor['longitude'] ?? ''); ?>" placeholder="36.817223">
                </div>
            </div>
            
            <div class="form-group">
                <label>Store Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Tell customers about your store..."><?php echo htmlspecialchars($vendor['description'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
        </form>
    </div>
    
    <!-- Change Password Form -->
    <div class="profile-form-container">
        <h2 style="color:green;">Change Password</h2>
        <form method="POST" action="">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                    <div class="info-text">Minimum 6 characters</div>
                </div>
                
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>
            
            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
    
    <!-- Store Settings -->
    <div class="profile-form-container">
        <h2 style="color:green;">Store Settings</h2>
        
        <div class="form-group">
            <label>Store Status</label>
            <select class="form-control" id="store_status" onchange="updateStoreStatus(this.value)">
                <option value="active" <?php echo ($vendor['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active - Accepting Orders</option>
                <option value="inactive" <?php echo ($vendor['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive - Not Accepting Orders</option>
                <option value="busy" <?php echo ($vendor['status'] ?? '') == 'busy' ? 'selected' : ''; ?>>Busy - Temporarily Unavailable</option>
            </select>
            <div class="info-text">When inactive, your store will not appear in search results</div>
        </div>
        
        <div class="form-group">
            <label>Delivery Options</label>
            <div style="margin-top: 10px;">
                <label style="display: block; margin-bottom: 10px;">
                    <input type="checkbox" id="delivery_enabled" <?php echo ($vendor['delivery_enabled'] ?? 1) == 1 ? 'checked' : ''; ?> onchange="toggleDelivery(this.checked)">
                    Enable Delivery Service
                </label>
                <div id="delivery_settings" style="display: <?php echo ($vendor['delivery_enabled'] ?? 1) == 1 ? 'block' : 'none'; ?>; margin-top: 15px;">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Base Delivery Fee (KES)</label>
                            <input type="number" id="delivery_fee" class="form-control" value="<?php echo $vendor['delivery_fee'] ?? 50; ?>">
                        </div>
                        <div class="form-group">
                            <label>Free Delivery Minimum (KES)</label>
                            <input type="number" id="free_delivery_min" class="form-control" value="<?php echo $vendor['free_delivery_min'] ?? 1000; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button onclick="saveStoreSettings()" class="btn btn-primary">Save Settings</button>
    </div>
    
    <!-- Business Hours -->
    <div class="profile-form-container">
        <h2 style="color:green;">Business Hours</h2>
        <div id="business_hours">
            <?php
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $hours_data = json_decode($vendor['business_hours'] ?? '{}', true);
            
            foreach($days as $day):
                $day_data = $hours_data[$day] ?? ['open' => '09:00', 'close' => '18:00', 'closed' => false];
            ?>
                <div class="form-row" style="margin-bottom: 15px;">
                    <div style="width: 120px;"><strong><?php echo $day; ?></strong></div>
                    <div style="flex: 1;">
                        <label style="display: inline-block; margin-right: 15px;">
                            <input type="checkbox" class="day-closed" data-day="<?php echo $day; ?>" <?php echo ($day_data['closed'] ?? false) ? 'checked' : ''; ?> onchange="toggleDayHours(this)">
                            Closed
                        </label>
                    </div>
                    <div class="day-hours" style="display: <?php echo ($day_data['closed'] ?? false) ? 'none' : 'flex'; ?>; gap: 10px;">
                        <input type="time" class="form-control day-open" data-day="<?php echo $day; ?>" value="<?php echo $day_data['open'] ?? '09:00'; ?>" style="width: 100px;">
                        <span>to</span>
                        <input type="time" class="form-control day-close" data-day="<?php echo $day; ?>" value="<?php echo $day_data['close'] ?? '18:00'; ?>" style="width: 100px;">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button onclick="saveBusinessHours()" class="btn btn-primary">Save Business Hours</button>
    </div>
    
</div>

<script>
// Store Status
function updateStoreStatus(status) {
    fetch('ajax/update_store_status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'status=' + status
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showMessage('Store status updated successfully', 'success');
        } else {
            showMessage('Error updating status', 'error');
        }
    });
}

// Delivery Settings
function toggleDelivery(enabled) {
    document.getElementById('delivery_settings').style.display = enabled ? 'block' : 'none';
}

function saveStoreSettings() {
    const delivery_enabled = document.getElementById('delivery_enabled').checked ? 1 : 0;
    const delivery_fee = document.getElementById('delivery_fee').value;
    const free_delivery_min = document.getElementById('free_delivery_min').value;
    
    fetch('ajax/update_store_settings.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `delivery_enabled=${delivery_enabled}&delivery_fee=${delivery_fee}&free_delivery_min=${free_delivery_min}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showMessage('Store settings saved successfully', 'success');
        } else {
            showMessage('Error saving settings', 'error');
        }
    });
}

// Business Hours
function toggleDayHours(checkbox) {
    const day = checkbox.getAttribute('data-day');
    const hoursDiv = checkbox.closest('.form-row').querySelector('.day-hours');
    hoursDiv.style.display = checkbox.checked ? 'none' : 'flex';
}

function saveBusinessHours() {
    const hours = {};
    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    
    days.forEach(day => {
        const row = document.querySelector(`.day-closed[data-day="${day}"]`);
        const closed = row ? row.checked : false;
        
        if(closed) {
            hours[day] = { closed: true };
        } else {
            const openInput = document.querySelector(`.day-open[data-day="${day}"]`);
            const closeInput = document.querySelector(`.day-close[data-day="${day}"]`);
            hours[day] = {
                open: openInput ? openInput.value : '09:00',
                close: closeInput ? closeInput.value : '18:00',
                closed: false
            };
        }
    });
    
    fetch('ajax/update_business_hours.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(hours)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            showMessage('Business hours saved successfully', 'success');
        } else {
            showMessage('Error saving business hours', 'error');
        }
    });
}

function showMessage(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'}`;
    alertDiv.innerHTML = message;
    
    const container = document.querySelector('.profile-container');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>

<?php include("../includes/footer.php"); ?>