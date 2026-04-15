<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// ✅ Add PHPMailer at the top
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id == 0) {
    header("Location: view_orders.php");
    exit();
}

// Get order details - using correct column names from your database
$order_query = $conn->query("
    SELECT o.*, v.shop_name as vendor_name
    FROM orders o
    JOIN vendors v ON o.vendor_id = v.id
    WHERE o.id = '$order_id' AND o.vendor_id = '$vendor_id'
");

if ($order_query->num_rows == 0) {
    echo "<div style='text-align:center; padding:50px;'>";
    echo "<h2>Order Not Found</h2>";
    echo "<p>This order does not exist or does not belong to your store.</p>";
    echo "<a href='view_orders.php' class='btn btn-primary'>Back to Orders</a>";
    echo "</div>";
    include("../includes/footer.php");
    exit();
}

$order = $order_query->fetch_assoc();

// Get customer info - using correct column names from your database
$customer_name = $order['customer_name'] ?? 'Customer';
$customer_email = $order['email'] ?? '';      // Your table uses 'email'
$customer_phone = $order['phone'] ?? '';      // Your table uses 'phone'

// If still no email, try to get from customers table (if it exists)
if (empty($customer_email) && !empty($order['customer_id'])) {
    $table_check = $conn->query("SHOW TABLES LIKE 'customers'");
    if ($table_check->num_rows > 0) {
        $customer_result = $conn->query("SELECT email, name, phone FROM customers WHERE id = '{$order['customer_id']}'");
        if ($customer_result && $customer_result->num_rows > 0) {
            $customer = $customer_result->fetch_assoc();
            $customer_email = $customer['email'];
            $customer_name = $customer['name'];
            $customer_phone = $customer['phone'];
        }
    }
}

// Check if vendor_messages table exists
$table_check = $conn->query("SHOW TABLES LIKE 'vendor_messages'");
$messages_table_exists = $table_check->num_rows > 0;

// Handle sending message using PHPMailer
$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $send_copy = isset($_POST['send_copy']) ? true : false;
    
    if (empty($subject)) {
        $error_message = "Please enter a subject.";
    } elseif (empty($message)) {
        $error_message = "Please enter your message.";
    } elseif (empty($customer_email)) {
        $error_message = "Customer email address is not available. Please contact the customer by phone (" . ($customer_phone ?: "not available") . ").";
    } else {
        // Send email using PHPMailer
        $email_sent = sendCustomerEmailPHPMailer($customer_email, $customer_name, $subject, $message, $order_id);
        
        if ($email_sent) {
            // Save message to database if table exists
            if ($messages_table_exists) {
                $conn->query("INSERT INTO vendor_messages (vendor_id, order_id, customer_email, subject, message, sent_at) 
                              VALUES ('$vendor_id', '$order_id', '$customer_email', '$subject', '$message', NOW())");
            }
            
            $success_message = "Message sent successfully to $customer_name!";
            
            // Clear form
            $_POST = array();
        } else {
            $error_message = "Failed to send email. Please try again or contact customer by phone.";
        }
    }
}

// ✅ PHPMailer Email Function (same as working view_orders.php)
function sendCustomerEmailPHPMailer($to, $name, $subject, $message, $order_id) {
    $mail = new PHPMailer(true);
    $order_number = str_pad($order_id, 8, '0', STR_PAD_LEFT);
    
    $email_subject = "Regarding Your Order #$order_number - $subject";
    
    $email_body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { padding: 20px; background: #f9f9f9; border-radius: 0 0 10px 10px; }
            .order-info { background: white; padding: 15px; border-radius: 8px; margin: 15px 0; border: 1px solid #e0e0e0; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            .btn { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Kekim E-commerce</h2>
            </div>
            <div class='content'>
                <h3>Hello $name,</h3>
                <p>You have received a message from the vendor regarding your order <strong>#$order_number</strong>.</p>
                
                <div class='order-info'>
                    <p><strong>Subject:</strong> $subject</p>
                    <p><strong>Message:</strong></p>
                    <p style='background: #f0f0f0; padding: 15px; border-radius: 5px;'>" . nl2br(htmlspecialchars($message)) . "</p>
                </div>
                
                <p>You can reply directly to this email to communicate with the vendor.</p>
                
                <div style='text-align: center; margin: 20px 0;'>
                    <a href='http://localhost/kekim_ecommerce/customer/track_order.php?id=$order_id' class='btn'>Track Your Order</a>
                </div>
                
                <p>Thank you for shopping with us!</p>
            </div>
            <div class='footer'>
                <p>Kekim E-commerce | Your Trusted Marketplace</p>
                <p>Questions? Contact us at jkimundi2001@gmail.com</p>
            </div>
        </div>
    </body>
    </html>";
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'jkimundi2001@gmail.com';
        $mail->Password = 'ksvdvvepwfizazsu';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('jkimundi2001@gmail.com', 'Kekim Sales');
        $mail->addAddress($to);
        
        // Send copy to vendor if requested
        if(isset($_POST['send_copy']) && $_POST['send_copy'] == 'on') {
            $mail->addCC('jkimundi2001@gmail.com');
        }
        
        $mail->isHTML(true);
        $mail->Subject = $email_subject;
        $mail->Body = $email_body;
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Email failed: " . $mail->ErrorInfo);
        return false;
    }
}

// Get previous messages (only if table exists)
$previous_messages = null;
if ($messages_table_exists) {
    $previous_messages = $conn->query("
        SELECT * FROM vendor_messages 
        WHERE order_id = '$order_id' 
        ORDER BY sent_at DESC 
        LIMIT 10
    ");
}
?>

<style>
.contact-container {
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
}

.page-header h1 {
    margin: 0 0 10px 0;
    color: white;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
}

.order-info-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.order-info-card h3 {
    margin: 0 0 15px 0;
    color: #333;
    border-left: 4px solid #667eea;
    padding-left: 15px;
}

.info-row {
    display: flex;
    padding: 8px 0;
    flex-wrap: wrap;
}

.info-label {
    width: 100px;
    font-weight: bold;
    color: #666;
}

.info-value {
    flex: 1;
    color: #333;
}

.contact-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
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

textarea.form-control {
    resize: vertical;
    min-height: 150px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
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
    text-decoration: none;
    display: inline-block;
}

.btn-secondary:hover {
    background: #5a6268;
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

.message-history {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.message-item {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    border-left: 4px solid #667eea;
}

.message-subject {
    font-weight: bold;
    color: #333;
    margin-bottom: 8px;
}

.message-date {
    font-size: 11px;
    color: #999;
    margin-bottom: 10px;
}

.message-content {
    color: #555;
    line-height: 1.5;
}

.contact-methods {
    display: flex;
    gap: 15px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.contact-method {
    flex: 1;
    text-align: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 15px 0;
}

.checkbox-group input {
    width: auto;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 20px;
    flex-wrap: wrap;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-pending { background: #ffc107; color: #333; }
.status-processing { background: #17a2b8; color: white; }
.status-shipped { background: #007bff; color: white; }
.status-delivered { background: #28a745; color: white; }
.status-cancelled { background: #dc3545; color: white; }

@media (max-width: 768px) {
    .info-row { flex-direction: column; }
    .info-label { width: 100%; margin-bottom: 5px; }
    .action-buttons { flex-direction: column; }
    .btn { width: 100%; text-align: center; }
    .contact-methods { flex-direction: column; }
}
</style>

<div class="contact-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>💬 Contact Customer</h1>
        <p>Communicate with customers about their orders</p>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Order Information -->
    <div class="order-info-card">
        <h3>📋 Order Information</h3>
        <div class="info-row">
            <div class="info-label">Order ID:</div>
            <div class="info-value">#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Customer Name:</div>
            <div class="info-value"><?php echo htmlspecialchars($customer_name); ?></div>
        </div>
        <?php if(!empty($customer_phone)): ?>
        <div class="info-row">
            <div class="info-label">Phone:</div>
            <div class="info-value">
                <?php echo htmlspecialchars($customer_phone); ?>
                <a href="tel:<?php echo $customer_phone; ?>" style="margin-left: 10px; background: #007bff; padding: 5px 10px; border-radius: 5px; font-size: 12px; text-decoration: none; color: white;">📞 Call</a>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $customer_phone); ?>" target="_blank" style="margin-left: 5px; background: #25D366; padding: 5px 10px; border-radius: 5px; font-size: 12px; text-decoration: none; color: white;">💬 WhatsApp</a>
            </div>
        </div>
        <?php endif; ?>
        <?php if(!empty($customer_email)): ?>
        <div class="info-row">
            <div class="info-label">Email:</div>
            <div class="info-value"><?php echo htmlspecialchars($customer_email); ?></div>
        </div>
        <?php endif; ?>
        <div class="info-row">
            <div class="info-label">Order Total:</div>
            <div class="info-value">KES <?php echo number_format($order['total'], 2); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Order Status:</div>
            <div class="info-value">
                <span class="status-badge status-<?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
        </div>
        
        <?php if(empty($customer_email) && empty($customer_phone)): ?>
            <div class="alert alert-info" style="margin-top: 15px;">
                <strong>⚠️ Note:</strong> No contact information available for this customer.
            </div>
        <?php elseif(empty($customer_email)): ?>
            <div class="alert alert-info" style="margin-top: 15px;">
                <strong>⚠️ Note:</strong> Customer email is not available. Please contact the customer by phone or WhatsApp.
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Contact Form (Email) -->
    <div class="contact-card">
        <h3>✉️ Send Email</h3>
        
        <?php if(!empty($customer_email)): ?>
        <form method="POST">
            <div class="form-group">
                <label>Subject *</label>
                <input type="text" name="subject" class="form-control" placeholder="e.g., Question about your order, Delivery update, etc." required>
            </div>
            
            <div class="form-group">
                <label>Message *</label>
                <textarea name="message" class="form-control" placeholder="Type your message here..." required></textarea>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" name="send_copy" id="send_copy">
                <label for="send_copy">Send a copy to myself</label>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="send_message" class="btn btn-primary">📧 Send Email</button>
                <a href="order_details.php?id=<?php echo $order_id; ?>" class="btn btn-secondary">← Back to Order</a>
            </div>
        </form>
        <?php else: ?>
            <div class="alert alert-danger">
                <strong>❌ Cannot send email:</strong> Customer email address is not available.
            </div>
            <div class="action-buttons">
                <a href="order_details.php?id=<?php echo $order_id; ?>" class="btn btn-secondary">← Back to Order</a>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Alternative Contact Methods (Phone/WhatsApp) -->
    <?php if(!empty($customer_phone)): ?>
    <div class="contact-card">
        <h3>📞 Alternative Contact Methods</h3>
        <div class="contact-methods">
            <div class="contact-method">
                <div style="font-size: 24px; margin-bottom: 10px;">📞</div>
                <strong>Phone Call</strong>
                <p style="font-size: 12px; margin-top: 5px;">Call the customer directly</p>
                <a href="tel:<?php echo $customer_phone; ?>" class="btn btn-primary" style="background: #007bff; padding: 8px 16px; font-size: 14px;">Call Now</a>
            </div>
            <div class="contact-method">
                <div style="font-size: 24px; margin-bottom: 10px;">💬</div>
                <strong>WhatsApp</strong>
                <p style="font-size: 12px; margin-top: 5px;">Send instant message via WhatsApp</p>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $customer_phone); ?>?text=Hello%20<?php echo urlencode($customer_name); ?>%2C%20I'm%20contacting%20you%20about%20your%20order%20%23<?php echo $order_id; ?>%20from%20Kekim%20E-commerce" target="_blank" class="btn btn-primary" style="background: #25D366; padding: 8px 16px; font-size: 14px;">WhatsApp Now</a>
            </div>
            <div class="contact-method">
                <div style="font-size: 24px; margin-bottom: 10px;">✉️</div>
                <strong>SMS</strong>
                <p style="font-size: 12px; margin-top: 5px;">Send text message</p>
                <a href="sms:<?php echo $customer_phone; ?>?body=Hello%20<?php echo urlencode($customer_name); ?>%2C%20Regarding%20your%20order%20%23<?php echo $order_id; ?>" class="btn btn-primary" style="background: #17a2b8; padding: 8px 16px; font-size: 14px;">Send SMS</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Message History -->
    <?php if($messages_table_exists && $previous_messages && $previous_messages->num_rows > 0): ?>
    <div class="message-history">
        <h3>📜 Message History</h3>
        <?php while($msg = $previous_messages->fetch_assoc()): ?>
            <div class="message-item">
                <div class="message-subject">📧 <?php echo htmlspecialchars($msg['subject']); ?></div>
                <div class="message-date">Sent: <?php echo date('M d, Y \a\t g:i A', strtotime($msg['sent_at'])); ?></div>
                <div class="message-content"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
    
</div>

<?php include("../includes/footer.php"); ?>