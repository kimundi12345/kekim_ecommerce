<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id == 0) {
    header("Location: shop.php");
    exit();
}

// Get order details
$order_query = $conn->query("
    SELECT o.*, v.shop_name as vendor_name, v.phone as vendor_phone, v.email as vendor_email
    FROM orders o
    JOIN vendors v ON o.vendor_id = v.id
    WHERE o.id = '$order_id'
");

if ($order_query->num_rows == 0) {
    echo "<div style='text-align:center; padding:50px;'>";
    echo "<h2>Order Not Found</h2>";
    echo "<p>The order you're looking for does not exist.</p>";
    echo "<a href='shop.php' class='btn btn-primary'>Continue Shopping</a>";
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

<style>
.track-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    text-align: center;
}

.page-header h1 {
    margin: 0 0 10px 0;
    color: white;
}

.order-status {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.status-timeline {
    display: flex;
    justify-content: space-between;
    margin: 30px 0;
    position: relative;
    flex-wrap: wrap;
}

.status-timeline::before {
    content: '';
    position: absolute;
    top: 30px;
    left: 10%;
    width: 80%;
    height: 3px;
    background: #e0e0e0;
    z-index: 0;
}

.status-step {
    text-align: center;
    flex: 1;
    position: relative;
    z-index: 1;
    min-width: 80px;
}

.status-icon {
    width: 60px;
    height: 60px;
    background: #e0e0e0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 24px;
    transition: all 0.3s;
}

.status-step.active .status-icon {
    background: #28a745;
    color: white;
    box-shadow: 0 0 0 5px rgba(40,167,69,0.2);
}

.status-step.completed .status-icon {
    background: #28a745;
    color: white;
}

.status-label {
    font-size: 12px;
    font-weight: bold;
    color: #666;
}

.status-step.active .status-label,
.status-step.completed .status-label {
    color: #28a745;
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
    margin-bottom: 30px;
}

.items-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-weight: bold;
    color: #555;
}

.items-table td {
    padding: 12px;
    border-top: 1px solid #eee;
}

.product-image-sm {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 5px;
}

.summary-card {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.summary-total {
    font-size: 18px;
    font-weight: bold;
    color: #28a745;
    border-bottom: none;
    padding-top: 10px;
}

.btn {
    padding: 12px 24px;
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

.contact-vendor {
    background: #e8f5e9;
    border-radius: 15px;
    padding: 20px;
    text-align: center;
}

.contact-vendor h4 {
    margin: 0 0 10px 0;
    color: #333;
}

.contact-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

.btn-contact {
    padding: 8px 16px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.btn-call {
    background: #007bff;
    color: white;
}

.btn-wa {
    background: #25D366;
    color: white;
}

.btn-email {
    background: #dc3545;
    color: white;
}

@media (max-width: 768px) {
    .status-timeline {
        flex-direction: column;
        gap: 15px;
    }
    
    .status-timeline::before {
        display: none;
    }
    
    .status-step {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .status-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
        margin: 0;
    }
    
    .info-label {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .info-row {
        flex-direction: column;
    }
}
</style>

<div class="track-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>📦 Track Your Order</h1>
        <p>Order #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></p>
    </div>
    
    <!-- Order Status Timeline -->
    <div class="order-status">
        <h3 style="text-align: center; margin-bottom: 20px;">Order Status</h3>
        
        <div class="status-timeline">
            <?php
            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
            $current_status = strtolower($order['status']);
            $current_index = array_search($current_status, $statuses);
            
            $status_labels = [
                'pending' => ['icon' => '📝', 'label' => 'Order Placed'],
                'processing' => ['icon' => '⚙️', 'label' => 'Processing'],
                'shipped' => ['icon' => '🚚', 'label' => 'Shipped'],
                'delivered' => ['icon' => '✅', 'label' => 'Delivered']
            ];
            
            foreach($statuses as $index => $status):
                $is_completed = $index <= $current_index;
                $is_active = $index == $current_index;
            ?>
            <div class="status-step <?php echo $is_completed ? 'completed' : ''; ?> <?php echo $is_active ? 'active' : ''; ?>">
                <div class="status-icon"><?php echo $status_labels[$status]['icon']; ?></div>
                <div class="status-label"><?php echo $status_labels[$status]['label']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <?php if($current_status == 'pending'): ?>
                <p>⏳ Your order has been received and is waiting for processing.</p>
            <?php elseif($current_status == 'processing'): ?>
                <p>🔧 Your order is being prepared by the vendor.</p>
            <?php elseif($current_status == 'shipped'): ?>
                <p>🚚 Your order is on the way! 
                <?php if(!empty($order['tracking_number'])): ?>
                    <br>Tracking Number: <strong><?php echo $order['tracking_number']; ?></strong>
                <?php endif; ?>
                </p>
            <?php elseif($current_status == 'delivered'): ?>
                <p>✅ Your order has been delivered. Thank you for shopping with us!</p>
            <?php elseif($current_status == 'cancelled'): ?>
                <p>❌ This order has been cancelled.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Order Information -->
    <div class="order-info-card">
        <h3>📋 Order Information</h3>
        <div class="info-row">
            <div class="info-label">Order ID:</div>
            <div class="info-value">#<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Order Date:</div>
            <div class="info-value"><?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Order Status:</div>
            <div class="info-value">
                <span class="status-badge status-<?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
        </div>
        <?php if(!empty($order['tracking_number'])): ?>
        <div class="info-row">
            <div class="info-label">Tracking Number:</div>
            <div class="info-value"><?php echo $order['tracking_number']; ?></div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Order Items -->
    <h3 style="margin-bottom: 15px;">🛍️ Order Items</h3>
    <div style="overflow-x: auto;">
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <?php if(!empty($item['image'])): ?>
                                <img src="../assets/images/<?php echo $item['image']; ?>" class="product-image-sm">
                            <?php else: ?>
                                <div style="width: 40px; height: 40px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 5px;">📦</div>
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
        <div class="summary-row">
            <span>Subtotal:</span>
            <span>KES <?php echo number_format($subtotal, 2); ?></span>
        </div>
        <div class="summary-row">
            <span>Delivery Fee:</span>
            <span>KES <?php echo number_format($delivery_fee, 2); ?></span>
        </div>
        <div class="summary-row summary-total">
            <span>Total:</span>
            <span>KES <?php echo number_format($total, 2); ?></span>
        </div>
    </div>
    
    <!-- Contact Vendor -->
    <div class="contact-vendor">
        <h4>📞 Need Help?</h4>
        <p>Contact the vendor directly for any questions about your order</p>
        <div class="contact-buttons">
            <a href="tel:<?php echo $order['vendor_phone']; ?>" class="btn-contact btn-call">📞 Call Vendor</a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $order['vendor_phone']); ?>?text=Hello%2C%20I%20have%20a%20question%20about%20my%20order%20%23<?php echo $order_id; ?>" target="_blank" class="btn-contact btn-wa">💬 WhatsApp</a>
            <a href="mailto:<?php echo $order['vendor_email']; ?>?subject=Question%20about%20Order%20%23<?php echo $order_id; ?>" class="btn-contact btn-email">✉️ Email</a>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div style="display: flex; gap: 15px; justify-content: center; margin-top: 30px;">
        <a href="shop.php" class="btn btn-primary">🛒 Continue Shopping</a>
        <a href="index.php" class="btn btn-secondary">🏠 Back to Home</a>
    </div>
    
</div>

<style>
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
</style>

<?php ?>