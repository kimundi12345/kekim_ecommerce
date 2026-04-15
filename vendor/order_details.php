<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// ✅ CORRECT: Put require and use at the TOP of the file
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($order_id == 0) {
    header("Location: view_orders.php");
    exit();
}

// Get order details
$order_query = $conn->query("
    SELECT o.*, 
           v.shop_name as vendor_name
    FROM orders o
    JOIN vendors v ON o.vendor_id = v.id
    WHERE o.id = '$order_id' AND o.vendor_id = '$vendor_id'
");

if($order_query->num_rows == 0) {
    echo "<div style='text-align:center; padding:50px;'>";
    echo "<h2>Order Not Found</h2>";
    echo "<p>This order does not exist or does not belong to your store.</p>";
    echo "<a href='view_orders.php' class='btn btn-primary'>Back to Orders</a>";
    echo "</div>";
    include("../includes/footer.php");
    exit();
}

$order = $order_query->fetch_assoc();

// Get order items
$items_query = $conn->query("
    SELECT oi.*, p.name as product_name, p.image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = '$order_id'
");

// Update order status and send email
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE orders SET status = '$new_status' WHERE id = '$order_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Order status updated to " . ucfirst($new_status) . "!";
        
        // Send email notification for shipped or delivered status
        if($new_status == 'Shipped' || $new_status == 'Delivered') {
            sendOrderStatusEmail($order_id, $new_status, $conn);
        }
        
        // Refresh order data
        $order['status'] = $new_status;
    } else {
        $error_message = "Error updating status: " . $conn->error;
    }
}

// Email Function - NO require or use inside function
function sendOrderStatusEmail($order_id, $status, $conn) {
    // Get order and customer details
    $order_query = $conn->query("SELECT * FROM orders WHERE id='$order_id'");
    $order = $order_query->fetch_assoc();
    
    $customer_email = $order['email'] ?? null;
    $customer_name = $order['customer_name'] ?? 'Customer';
    
    if(empty($customer_email)) {
        return false;
    }
    
    // Prepare email content
    if($status == "Shipped"){
        $subject = "📦 Your Order #" . str_pad($order_id, 8, '0', STR_PAD_LEFT) . " Has Been Shipped!";
        $body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Kekim E-commerce</h2>
                </div>
                <div class='content'>
                    <h3>Hello $customer_name,</h3>
                    <p>Great news! Your order <strong>#" . str_pad($order_id, 8, '0', STR_PAD_LEFT) . "</strong> has been <strong>SHIPPED</strong> 🚚.</p>
                    <p>Your package is on its way to you!</p>
                    <p><strong>Order Total:</strong> KES " . number_format($order['total'], 2) . "</p>
                    <p>Thank you for shopping with Kekim Sales.</p>
                </div>
                <div class='footer'>
                    <p>Kekim E-commerce | Your Trusted Marketplace</p>
                </div>
            </div>
        </body>
        </html>";
    } elseif($status == "Delivered") {
        $subject = "✅ Your Order #" . str_pad($order_id, 8, '0', STR_PAD_LEFT) . " Has Been Delivered!";
        $body = "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .footer { text-align: center; padding: 20px; color: #666; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Kekim E-commerce</h2>
                </div>
                <div class='content'>
                    <h3>Hello $customer_name,</h3>
                    <p>Your order <strong>#" . str_pad($order_id, 8, '0', STR_PAD_LEFT) . "</strong> has been <strong>DELIVERED</strong> 🎉.</p>
                    <p>We hope you enjoy your purchase!</p>
                    <p><strong>Order Total:</strong> KES " . number_format($order['total'], 2) . "</p>
                    <p>Thank you for shopping with Kekim Sales.</p>
                </div>
                <div class='footer'>
                    <p>Kekim E-commerce | Your Trusted Marketplace</p>
                </div>
            </div>
        </body>
        </html>";
    } else {
        return false;
    }
    
    // Send email using PHPMailer
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jkimundi2001@gmail.com';
        $mail->Password = 'ksvdvvepwfizazsu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('jkimundi2001@gmail.com', 'Kekim Sales');
        $mail->addAddress($customer_email);
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Email failed: " . $mail->ErrorInfo);
        return false;
    }
}

// Add tracking number
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_tracking'])) {
    $tracking_number = mysqli_real_escape_string($conn, $_POST['tracking_number']);
    $update_query = "UPDATE orders SET tracking_number = '$tracking_number' WHERE id = '$order_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Tracking number added successfully!";
        $order['tracking_number'] = $tracking_number;
    } else {
        $error_message = "Error adding tracking number";
    }
}

// Calculate totals
$subtotal = 0;
$items = [];
while($item = $items_query->fetch_assoc()) {
    $items[] = $item;
    $subtotal += $item['price'] * $item['quantity'];
}

$delivery_fee = $order['delivery_fee'] ?? 50;
$total = $subtotal + $delivery_fee;
?>

<!-- Keep your existing HTML/CSS here (same as before) -->
<!-- The HTML section remains unchanged from your original -->

<style>
.order-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.order-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.order-header h1 {
    margin: 0 0 10px 0;
}

.order-id {
    font-size: 14px;
    opacity: 0.9;
}

.status-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
}

.status-pending { background: #ffc107; color: #333; }
.status-processing { background: #17a2b8; color: white; }
.status-shipped { background: #007bff; color: white; }
.status-delivered { background: #28a745; color: white; }
.status-cancelled { background: #dc3545; color: white; }

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.info-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-card h3 {
    margin: 0 0 15px 0;
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 10px;
}

.info-row {
    display: flex;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

.info-label {
    width: 120px;
    font-weight: bold;
    color: #666;
}

.info-value {
    flex: 1;
    color: #333;
}

.items-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.items-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
}

.items-table td {
    padding: 15px;
    border-top: 1px solid #eee;
    vertical-align: middle;
}

.product-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
}

.summary-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.summary-total {
    font-size: 20px;
    font-weight: bold;
    color: #28a745;
    border-bottom: none;
    margin-top: 10px;
    padding-top: 10px;
}

.status-form {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary { background: #667eea; color: white; }
.btn-primary:hover { background: #5a67d8; }
.btn-success { background: #28a745; color: white; }
.btn-success:hover { background: #218838; }
.btn-secondary { background: #6c757d; color: white; }
.btn-secondary:hover { background: #5a6268; }

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

@media (max-width: 768px) {
    .order-info-grid { grid-template-columns: 1fr; }
    .items-table { font-size: 12px; }
    .items-table th, .items-table td { padding: 8px; }
    .action-buttons { flex-direction: column; }
    .btn { width: 100%; text-align: center; }
    .info-label { width: 100%; margin-bottom: 5px; }
}
</style>

<div class="order-container">
    
    <?php if(isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Order Header -->
    <div class="order-header">
        <h1>Order #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></h1>
        <div class="order-id">Placed on <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></div>
        <div style="margin-top: 15px;">
            <span class="status-badge status-<?php echo $order['status']; ?>">
                <?php echo ucfirst($order['status']); ?>
            </span>
        </div>
    </div>
    
    <!-- Order Information -->
    <div class="order-info-grid">
        <div class="info-card">
            <h3>Order Information</h3>
            <div class="info-row">
                <div class="info-label">Order ID:</div>
                <div class="info-value">#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">Order Date:</div>
                <div class="info-value"><?php echo date('F j, Y', strtotime($order['created_at'])); ?></div>
            </div>
        </div>
        
        <div class="info-card">
            <h3>Customer Information</h3>
            <div class="info-row">
                <div class="info-label">Customer Name:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></div>
            </div>
            <?php if(!empty($order['email'])): ?>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
            </div>
            <?php endif; ?>
            <?php if(!empty($order['phone'])): ?>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value"><?php echo htmlspecialchars($order['phone']); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Order Items -->
    <h3 style="margin-bottom: 15px;">Order Items</h3>
    <div style="overflow-x: auto;">
        <table class="items-table">
            <thead>
                <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <?php if($item['image']): ?>
                                <img src="../assets/images/<?php echo $item['image']; ?>" class="product-image">
                            <?php else: ?>
                                <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">📦</div>
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                        </div>
                    </div>
                    <td>KES <?php echo number_format($item['price'], 2); ?></div>
                    <td><?php echo $item['quantity']; ?></div>
                    <td>KES <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </tr>
                <?php endforeach; ?>
            </tbody>
         </div>
    </div>
    
    <!-- Order Summary -->
    <div class="summary-card">
        <h3>Order Summary</h3>
        <div class="summary-row"><span>Subtotal:</span><span>KES <?php echo number_format($subtotal, 2); ?></span></div>
        <div class="summary-row"><span>Delivery Fee:</span><span>KES <?php echo number_format($delivery_fee, 2); ?></span></div>
        <div class="summary-row summary-total"><span>Total:</span><span>KES <?php echo number_format($total, 2); ?></span></div>
    </div>
    
    <!-- Update Order Status -->
    <div class="status-form">
        <h3>Update Order Status</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Order Status</label>
                <select name="status" class="form-control" required>
                    <option value="Pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>></option>
                    <option value="Processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                    <option value="Shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                    <option value="Delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                    <option value="Cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            </div>
            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
        </form>
    </div>
    
    <!-- Add Tracking Number -->
    <?php if(empty($order['tracking_number']) && $order['status'] == 'shipped'): ?>
        <div class="status-form">
            <h3>Add Tracking Number</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Tracking Number</label>
                    <input type="text" name="tracking_number" class="form-control" placeholder="Enter tracking number" required>
                </div>
                <button type="submit" name="add_tracking" class="btn btn-success">Add Tracking</button>
            </form>
        </div>
    <?php endif; ?>
    
    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="view_orders.php" class="btn btn-secondary">← Back to Orders</a>
        <a href="print_order.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" target="_blank">🖨️ Print Order</a>
        <a href="contact_customer.php?order_id=<?php echo $order['id']; ?>" class="btn btn-success">💬 Contact Customer</a>
    </div>
    
</div>

<?php include("../includes/footer.php"); ?>