<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($vendor_id == 0) {
    header("Location: vendors.php");
    exit();
}

// Get vendor details
$vendor_query = $conn->query("SELECT * FROM vendors WHERE id = '$vendor_id'");

if ($vendor_query->num_rows == 0) {
    header("Location: vendors.php");
    exit();
}

$vendor = $vendor_query->fetch_assoc();
$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_vendor'])) {
    $shop_name = mysqli_real_escape_string($conn, $_POST['shop_name']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $latitude = (float)$_POST['latitude'];
    $longitude = (float)$_POST['longitude'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE vendors SET 
                     shop_name = '$shop_name',
                     name = '$name',
                     email = '$email',
                     phone = '$phone',
                     location = '$location',
                     latitude = '$latitude',
                     longitude = '$longitude',
                     status = '$status'
                     WHERE id = '$vendor_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Vendor information updated successfully!";
        // Refresh vendor data
        $vendor_query = $conn->query("SELECT * FROM vendors WHERE id = '$vendor_id'");
        $vendor = $vendor_query->fetch_assoc();
    } else {
        $error_message = "Error updating vendor: " . $conn->error;
    }
}

// Handle password reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_password'])) {
    $new_password = password_hash('vendor123', PASSWORD_DEFAULT);
    $update_query = "UPDATE vendors SET password = '$new_password' WHERE id = '$vendor_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Password has been reset to: <strong>vendor123</strong>";
    } else {
        $error_message = "Error resetting password: " . $conn->error;
    }
}
?>

<style>
.edit-vendor-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.page-header h1 {
    margin: 0;
    color: white;
}

.page-header p {
    margin: 5px 0 0 0;
    opacity: 0.9;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary {
    background: #28a745;
    color: white;
}

.btn-primary:hover {
    background: #218838;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-warning {
    background: #ffc107;
    color: #333;
}

.btn-warning:hover {
    background: #e0a800;
}

.form-container {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    margin-bottom: 30px;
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
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.alert {
    padding: 15px;
    border-radius: 8px;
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

.coordinates-info {
    background: #f8f9fa;
    padding: 10px;
    border-radius: 5px;
    margin-top: 10px;
    font-size: 12px;
}

.password-reset-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .page-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .action-buttons {
        justify-content: center;
    }
}
</style>

<div class="edit-vendor-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>✏️ Edit Vendor</h1>
            <p>Update vendor information and settings</p>
        </div>
        <div class="action-buttons">
            <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-secondary">← Back to Vendor</a>
            <a href="vendors.php" class="btn btn-secondary">📋 All Vendors</a>
        </div>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Edit Form -->
    <div class="form-container">
        <form method="POST">
            <div class="form-group">
                <label>Shop Name *</label>
                <input type="text" name="shop_name" class="form-control" value="<?php echo htmlspecialchars($vendor['shop_name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Owner Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($vendor['name'] ?? ''); ?>">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($vendor['email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($vendor['phone']); ?>" required>
                    <div class="info-text">Format: 254700000000</div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Store Location</label>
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
            
            <?php if(!empty($vendor['latitude']) && !empty($vendor['longitude'])): ?>
                <div class="coordinates-info">
                    📍 <strong>Current Location:</strong> <?php echo $vendor['latitude']; ?>, <?php echo $vendor['longitude']; ?>
                    <a href="https://www.google.com/maps?q=<?php echo $vendor['latitude']; ?>,<?php echo $vendor['longitude']; ?>" target="_blank">View on Map →</a>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label>Vendor Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?php echo ($vendor['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo ($vendor['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    <option value="pending" <?php echo ($vendor['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                </select>
                <div class="info-text">Inactive vendors cannot log in or sell products</div>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="submit" name="update_vendor" class="btn btn-primary">💾 Save Changes</button>
                <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
    
    <!-- Password Reset Section -->
    <div class="form-container">
        <h3 style="margin: 0 0 20px 0; color: #333;">🔐 Password Management</h3>
        
        <div class="password-reset-box">
            <p><strong>Reset Vendor Password</strong></p>
            <p>Resetting the password will set it to: <code style="background: #e9ecef; padding: 5px 10px; border-radius: 5px;">vendor123</code></p>
            <p class="info-text">The vendor can change their password after logging in.</p>
            
            <form method="POST" style="margin-top: 15px;" onsubmit="return confirm('Are you sure you want to reset this vendor\'s password? They will need to use the new password to log in.')">
                <button type="submit" name="reset_password" class="btn btn-warning">🔄 Reset Password to Default</button>
            </form>
        </div>
    </div>
    
    <!-- Vendor Statistics -->
    <div class="form-container">
        <h3 style="margin: 0 0 20px 0; color: #333;">📊 Vendor Statistics</h3>
        
        <?php
        $stats_products = $conn->query("SELECT COUNT(*) as total FROM products WHERE vendor_id = '$vendor_id'")->fetch_assoc()['total'] ?? 0;
        $stats_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE vendor_id = '$vendor_id'")->fetch_assoc()['total'] ?? 0;
        $stats_revenue = $conn->query("SELECT SUM(total) as total FROM orders WHERE vendor_id = '$vendor_id' AND status = 'delivered'")->fetch_assoc()['total'] ?? 0;
        ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
            <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <div style="font-size: 28px; font-weight: bold; color: #28a745;"><?php echo $stats_products; ?></div>
                <div style="color: #666;">Products</div>
            </div>
            <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <div style="font-size: 28px; font-weight: bold; color: #007bff;"><?php echo $stats_orders; ?></div>
                <div style="color: #666;">Orders</div>
            </div>
            <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <div style="font-size: 28px; font-weight: bold; color: #28a745;">KES <?php echo number_format($stats_revenue, 0); ?></div>
                <div style="color: #666;">Revenue</div>
            </div>
        </div>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="view_vendor.php?id=<?php echo $vendor_id; ?>" class="btn btn-secondary">View Full Vendor Details →</a>
        </div>
    </div>
    
    <!-- Danger Zone -->
    <div class="form-container" style="border: 2px solid #dc3545;">
        <h3 style="margin: 0 0 20px 0; color: #dc3545;">⚠️ Danger Zone</h3>
        
        <div class="password-reset-box" style="background: #f8d7da;">
            <p><strong>Delete Vendor Account</strong></p>
            <p>This action will permanently delete the vendor and all their products.</p>
            <p class="info-text">This action cannot be undone.</p>
            
            <a href="?delete=1" class="btn btn-danger" onclick="return confirm('⚠️ WARNING: This will permanently delete this vendor and ALL their products! This action cannot be undone. Are you absolutely sure?')">🗑️ Delete Vendor Permanently</a>
        </div>
    </div>
    
</div>

<?php include("../includes/footer.php"); ?>