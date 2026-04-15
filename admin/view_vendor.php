<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Add PHPMailer
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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
$vendor_query = $conn->query("
    SELECT * FROM vendors WHERE id = '$vendor_id'
");

if ($vendor_query->num_rows == 0) {
    echo "<div style='text-align:center; padding:50px;'>";
    echo "<h2>Vendor Not Found</h2>";
    echo "<p>The vendor you're looking for does not exist.</p>";
    echo "<a href='vendors.php' class='btn btn-primary'>Back to Vendors</a>";
    echo "</div>";
    include("../includes/footer.php");
    exit();
}

$vendor = $vendor_query->fetch_assoc();

// Handle email sending using PHPMailer
$email_sent = false;
$email_error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_email'])) {
    $to = $vendor['email'];
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $shop_name = $vendor['shop_name'];
    
    if (empty($subject)) {
        $email_error = "Please enter a subject.";
    } elseif (empty($message)) {
        $email_error = "Please enter a message.";
    } else {
        $mail = new PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'jkimundi2001@gmail.com';
            $mail->Password   = 'ksvdvvepwfizazsu';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            // Recipients
            $mail->setFrom('jkimundi2001@gmail.com', 'Kekim Admin');
            $mail->addAddress($to, $shop_name);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            
            $email_body = "
            <!DOCTYPE html>
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                    .content { padding: 20px; background: #f9f9f9; border-radius: 0 0 10px 10px; }
                    .message-box { background: white; padding: 15px; border-radius: 8px; margin: 15px 0; border: 1px solid #e0e0e0; }
                    .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Kekim E-commerce - Admin Message</h2>
                    </div>
                    <div class='content'>
                        <p>Dear <strong>" . htmlspecialchars($shop_name) . "</strong>,</p>
                        <p>You have received a message from the administrator:</p>
                        <div class='message-box'>
                            <p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>
                            <p><strong>Message:</strong></p>
                            <p>" . nl2br(htmlspecialchars($message)) . "</p>
                        </div>
                        <p>If you have any questions, please reply to this email.</p>
                        <p>Thank you,<br>Kekim Admin Team</p>
                    </div>
                    <div class='footer'>
                        <p>© " . date('Y') . " Kekim E-commerce. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>";
            
            $mail->Body = $email_body;
            $mail->AltBody = strip_tags($message);
            
            $mail->send();
            $email_sent = true;
            
        } catch (Exception $e) {
            $email_error = "Failed to send email: " . $mail->ErrorInfo;
        }
    }
}

// Get vendor products
$products_query = $conn->query("
    SELECT * FROM products 
    WHERE vendor_id = '$vendor_id' 
    ORDER BY id DESC
");

// Get vendor orders
$orders_query = $conn->query("
    SELECT * FROM orders 
    WHERE vendor_id = '$vendor_id' 
    ORDER BY id DESC 
    LIMIT 10
");

// Calculate statistics
$total_products = $conn->query("
    SELECT COUNT(*) as total FROM products WHERE vendor_id = '$vendor_id'
")->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("
    SELECT COUNT(*) as total FROM orders WHERE vendor_id = '$vendor_id'
")->fetch_assoc()['total'] ?? 0;

$total_revenue = $conn->query("
    SELECT SUM(total) as revenue FROM orders 
    WHERE vendor_id = '$vendor_id' AND status = 'delivered'
")->fetch_assoc()['revenue'] ?? 0;

$total_customers = $conn->query("
    SELECT COUNT(DISTINCT customer_name) as total FROM orders 
    WHERE vendor_id = '$vendor_id' AND customer_name IS NOT NULL AND customer_name != ''
")->fetch_assoc()['total'] ?? 0;

// Handle vendor status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $update_query = "UPDATE vendors SET status = '$new_status' WHERE id = '$vendor_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Vendor status updated to " . ucfirst($new_status) . "!";
        $vendor['status'] = $new_status;
    } else {
        $error_message = "Error updating status: " . $conn->error;
    }
}

// Handle vendor deletion
if (isset($_GET['delete']) && $_GET['delete'] == '1') {
    $conn->query("DELETE FROM products WHERE vendor_id = '$vendor_id'");
    $conn->query("DELETE FROM vendors WHERE id = '$vendor_id'");
    header("Location: vendors.php?deleted=1");
    exit();
}
?>

<style>
.vendor-container {
    max-width: 1200px;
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

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background: white;
    margin: 10% auto;
    width: 500px;
    border-radius: 15px;
    box-shadow: 0 5px 30px rgba(0,0,0,0.3);
    animation: slideIn 0.3s;
}

@keyframes slideIn {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
}

.modal-header .close {
    font-size: 28px;
    cursor: pointer;
    transition: transform 0.3s;
}

.modal-header .close:hover {
    transform: scale(1.2);
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 15px 25px 25px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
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
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 14px;
}

.info-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-card h3 {
    margin: 0 0 20px 0;
    color: #333;
    border-left: 4px solid #667eea;
    padding-left: 15px;
}

.info-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.info-label {
    width: 150px;
    font-weight: bold;
    color: #666;
}

.info-value {
    flex: 1;
    color: #333;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-inactive {
    background: #f8d7da;
    color: #721c24;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.section-title {
    font-size: 20px;
    font-weight: bold;
    margin: 30px 0 20px 0;
    color: #333;
    border-left: 4px solid #667eea;
    padding-left: 15px;
}

.data-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.data-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
    border-bottom: 2px solid #dee2e6;
}

.data-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.product-image {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 5px;
}

.status-form {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-top: 20px;
}

.status-select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    margin-right: 10px;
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

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .info-label {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .info-row {
        flex-direction: column;
    }
    
    .data-table {
        font-size: 12px;
    }
    
    .data-table th,
    .data-table td {
        padding: 8px;
    }
    
    .modal-content {
        width: 95%;
        margin: 20% auto;
    }
}
</style>

<div class="vendor-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>🏪 Vendor Details</h1>
            <p>View and manage vendor information</p>
        </div>
        <div class="action-buttons">
            <a href="vendors.php" class="btn btn-secondary">← Back to Vendors</a>
            <a href="?delete=1" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this vendor? This will also delete all their products. This action cannot be undone.')">🗑️ Delete Vendor</a>
        </div>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if(isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <?php if($email_sent): ?>
        <div class="alert alert-success">✅ Email sent successfully to <?php echo htmlspecialchars($vendor['email']); ?>!</div>
    <?php endif; ?>
    
    <?php if($email_error): ?>
        <div class="alert alert-danger">❌ <?php echo $email_error; ?></div>
    <?php endif; ?>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-number" style="color: #28a745;"><?php echo $total_products; ?></div>
            <small>Active listings</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-number" style="color: #007bff;"><?php echo $total_orders; ?></div>
            <small>All time orders</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-number" style="color: #28a745;">KES <?php echo number_format($total_revenue, 2); ?></div>
            <small>From delivered orders</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-number" style="color: #17a2b8;"><?php echo $total_customers; ?></div>
            <small>Unique customers served</small>
        </div>
    </div>
    
    <!-- Vendor Information -->
    <div class="info-card">
        <h3>📋 Vendor Information</h3>
        
        <div class="info-row">
            <div class="info-label">Vendor ID:</div>
            <div class="info-value">#<?php echo $vendor['id']; ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Shop Name:</div>
            <div class="info-value"><strong><?php echo htmlspecialchars($vendor['shop_name']); ?></strong></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Owner Name:</div>
            <div class="info-value"><?php echo htmlspecialchars($vendor['name'] ?? 'Not specified'); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Email Address:</div>
            <div class="info-value"><?php echo htmlspecialchars($vendor['email']); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Phone Number:</div>
            <div class="info-value"><?php echo htmlspecialchars($vendor['phone']); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Location:</div>
            <div class="info-value"><?php echo htmlspecialchars($vendor['location'] ?? 'Not specified'); ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Coordinates:</div>
            <div class="info-value">
                Lat: <?php echo $vendor['latitude']; ?>, Lng: <?php echo $vendor['longitude']; ?>
                <?php if(!empty($vendor['latitude']) && !empty($vendor['longitude'])): ?>
                    <a href="https://www.google.com/maps?q=<?php echo $vendor['latitude']; ?>,<?php echo $vendor['longitude']; ?>" target="_blank" style="margin-left: 10px;">View on Map →</a>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">
                <span class="status-badge status-<?php echo $vendor['status'] ?? 'active'; ?>">
                    <?php echo ucfirst($vendor['status'] ?? 'Active'); ?>
                </span>
            </div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Registered:</div>
            <div class="info-value"><?php echo date('F j, Y \a\t g:i A', strtotime($vendor['created_at'])); ?></div>
        </div>
    </div>
    
    <!-- Update Vendor Status -->
    <div class="info-card">
        <h3>⚙️ Update Vendor Status</h3>
        <form method="POST" class="status-form" style="padding: 0;">
            <select name="status" class="status-select">
                <option value="active" <?php echo ($vendor['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="inactive" <?php echo ($vendor['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                <option value="pending" <?php echo ($vendor['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
            </select>
            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
        </form>
    </div>
    
    <!-- Vendor Products -->
    <div class="section-title">📦 Vendor Products (<?php echo $total_products; ?>)</div>
    <?php if($products_query && $products_query->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $products_query->fetch_assoc()): 
                        $stock_class = $product['stock'] == 0 ? 'status-inactive' : ($product['stock'] <= 5 ? 'status-pending' : 'status-active');
                        $stock_text = $product['stock'] == 0 ? 'Out of Stock' : ($product['stock'] <= 5 ? 'Low Stock' : 'In Stock');
                    ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <?php if(!empty($product['image'])): ?>
                                    <img src="../assets/images/<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">📦</div>
                                <?php endif; ?>
                             </div>
                            <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></div>
                            <td>KES <?php echo number_format($product['price'], 2); ?></div>
                            <td><?php echo $product['stock']; ?> units</div>
                            <td><span class="status-badge <?php echo $stock_class; ?>"><?php echo $stock_text; ?></span></div>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-warning" style="padding: 4px 8px; font-size: 12px;">Edit</a>
                                <a href="view_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 4px 8px; font-size: 12px;">View</a>
                            </div>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
             </div>
        </div>
    <?php else: ?>
        <div style="background: white; border-radius: 10px; padding: 40px; text-align: center;">
            <p style="color: #999;">This vendor has not added any products yet.</p>
        </div>
    <?php endif; ?>
    
    <!-- Recent Orders -->
    <div class="section-title">📋 Recent Orders</div>
    <?php if($orders_query && $orders_query->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $orders_query->fetch_assoc()): 
                        $status_class = '';
                        switch($order['status']) {
                            case 'delivered':
                                $status_class = 'status-active';
                                break;
                            case 'shipped':
                                $status_class = 'status-pending';
                                break;
                            default:
                                $status_class = 'status-inactive';
                        }
                    ?>
                        <tr>
                            <td>#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></div>
                            <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></div>
                            <td>KES <?php echo number_format($order['total'], 2); ?></div>
                            <td><span class="status-badge <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span></div>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                            <td>
                               
                            </div>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
             </div>
        </div>
        <div style="margin-top: 15px; text-align: right;">
            <a href="orders.php?vendor=<?php echo $vendor_id; ?>" class="btn btn-secondary">View All Orders →</a>
        </div>
    <?php else: ?>
        <div style="background: white; border-radius: 10px; padding: 40px; text-align: center;">
            <p style="color: #999;">No orders from this vendor yet.</p>
        </div>
    <?php endif; ?>
    
    <!-- Quick Actions -->
    <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
        <a href="edit_vendor.php?id=<?php echo $vendor['id']; ?>" class="btn btn-warning">✏️ Edit Vendor</a>
        <a href="../vendor/dashboard.php?vendor=<?php echo $vendor['id']; ?>" class="btn btn-info" target="_blank">👁️ View Vendor Dashboard</a>
        <button onclick="openEmailModal()" class="btn btn-primary">📧 Email Vendor</button>
    </div>
    
</div>

<!-- Email Modal -->
<div id="emailModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>📧 Send Email to <?php echo htmlspecialchars($vendor['shop_name']); ?></h3>
            <span class="close" onclick="closeEmailModal()">&times;</span>
        </div>
        <form method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label>To:</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($vendor['email']); ?>" readonly disabled>
                </div>
                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" name="subject" class="form-control" placeholder="Enter email subject" required>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" class="form-control" placeholder="Type your message here..." required></textarea>
                </div>
                <div class="form-group">
                    <small style="color: #666;">📧 The vendor will receive this message via email</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEmailModal()">Cancel</button>
                <button type="submit" name="send_email" class="btn btn-primary">📧 Send Email</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEmailModal() {
    document.getElementById('emailModal').style.display = 'block';
}

function closeEmailModal() {
    document.getElementById('emailModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    var modal = document.getElementById('emailModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php ?>