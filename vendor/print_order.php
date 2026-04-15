<?php
session_start();
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    die("Unauthorized access");
}

$vendor_id = $_SESSION['vendor_id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($order_id == 0) {
    die("Invalid order ID");
}

// Get order details
$order_query = $conn->query("
    SELECT o.*, 
           v.shop_name as vendor_name,
           v.phone as vendor_phone,
           v.email as vendor_email,
           v.location as vendor_location
    FROM orders o
    JOIN vendors v ON o.vendor_id = v.id
    WHERE o.id = '$order_id' AND o.vendor_id = '$vendor_id'
");

if($order_query->num_rows == 0) {
    die("Order not found");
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?> - Kekim E-commerce</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        .print-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .print-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        
        .print-header p {
            margin: 0;
            opacity: 0.9;
        }
        
        .order-info {
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .order-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-section h3 {
            margin: 0 0 10px 0;
            color: #667eea;
            font-size: 16px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
            display: inline-block;
        }
        
        .info-row {
            margin: 8px 0;
            display: flex;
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
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #ffc107;
            color: #333;
        }
        
        .status-processing {
            background: #17a2b8;
            color: white;
        }
        
        .status-shipped {
            background: #007bff;
            color: white;
        }
        
        .status-delivered {
            background: #28a745;
            color: white;
        }
        
        .status-cancelled {
            background: #dc3545;
            color: white;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #555;
            border-bottom: 2px solid #dee2e6;
        }
        
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .items-table tr:last-child td {
            border-bottom: none;
        }
        
        .summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }
        
        .summary-total {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            border-top: 2px solid #dee2e6;
            margin-top: 10px;
            padding-top: 10px;
        }
        
        .print-footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #e0e0e0;
        }
        
        .print-button {
            text-align: center;
            margin: 20px auto;
        }
        
        .btn-print {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .btn-print:hover {
            background: #5a67d8;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .print-button {
                display: none;
            }
            
            .print-container {
                box-shadow: none;
                margin: 0;
            }
            
            .info-section {
                break-inside: avoid;
            }
            
            .items-table {
                break-inside: avoid;
            }
        }
        
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .info-label {
                width: 80px;
            }
            
            .items-table {
                font-size: 12px;
            }
            
            .items-table th,
            .items-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="print-button">
        <button onclick="window.print()" class="btn-print">🖨️ Print Order</button>
        <button onclick="window.close()" class="btn-print" style="background: #6c757d; margin-left: 10px;">✖️ Close</button>
    </div>
    
    <div class="print-container">
        <!-- Header -->
        <div class="print-header">
            <h1>Kekim E-commerce</h1>
            <p>Order Confirmation & Receipt</p>
        </div>
        
        <!-- Order Information -->
        <div class="order-info">
            <div class="order-title">
                Order #<?php echo str_pad($order['id'], 8, '0', STR_PAD_LEFT); ?>
                <span class="status-badge status-<?php echo $order['status']; ?>" style="margin-left: 10px;">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
            
            <div class="info-grid">
                <div class="info-section">
                    <h3>📅 Order Details</h3>
                    <div class="info-row">
                        <div class="info-label">Order Date:</div>
                        <div class="info-value"><?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Payment Method:</div>
                        <div class="info-value"><?php echo ucfirst($order['payment_method'] ?? 'mpesa'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Payment Status:</div>
                        <div class="info-value">
                            <span style="color: <?php echo ($order['payment_status'] ?? 'paid') == 'paid' ? '#28a745' : '#ffc107'; ?>">
                                <?php echo ucfirst($order['payment_status'] ?? 'Paid'); ?>
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>🏪 Store Information</h3>
                    <div class="info-row">
                        <div class="info-label">Store Name:</div>
                        <div class="info-value"><?php echo htmlspecialchars($order['vendor_name']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Phone:</div>
                        <div class="info-value"><?php echo htmlspecialchars($order['vendor_phone']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div class="info-value"><?php echo htmlspecialchars($order['vendor_email']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Location:</div>
                        <div class="info-value"><?php echo htmlspecialchars($order['vendor_location'] ?? 'N/A'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Customer Information -->
            <div class="info-section" style="margin-top: 10px;">
                <h3>👤 Customer Information</h3>
                <div class="info-row">
                    <div class="info-label">Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest Customer'); ?></div>
                </div>
                <?php if(!empty($order['customer_email'])): ?>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['customer_email']); ?></div>
                </div>
                <?php endif; ?>
                <?php if(!empty($order['customer_phone'])): ?>
                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                </div>
                <?php endif; ?>
                <?php if(!empty($order['shipping_address'])): ?>
                <div class="info-row">
                    <div class="info-label">Address:</div>
                    <div class="info-value"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Order Items -->
        <div style="padding: 0 20px;">
            <h3 style="margin: 20px 0 10px 0;">🛍️ Order Items</h3>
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
                            <strong><?php echo htmlspecialchars($item['product_name']); ?></strong>
                            <?php if(!empty($item['image'])): ?>
                            <br><small style="color: #999;">SKU: <?php echo $item['product_id']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td>KES <?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>KES <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Order Summary -->
        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>KES <?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Delivery Fee:</span>
                <span>KES <?php echo number_format($delivery_fee, 2); ?></span>
            </div>
            <?php if(!empty($order['discount']) && $order['discount'] > 0): ?>
            <div class="summary-row">
                <span>Discount:</span>
                <span>- KES <?php echo number_format($order['discount'], 2); ?></span>
            </div>
            <?php endif; ?>
            <div class="summary-row summary-total">
                <span>Total Amount:</span>
                <span>KES <?php echo number_format($total, 2); ?></span>
            </div>
        </div>
        
        <!-- Tracking Information -->
        <?php if(!empty($order['tracking_number'])): ?>
        <div style="padding: 0 20px 20px 20px;">
            <div class="info-section">
                <h3>📦 Tracking Information</h3>
                <div class="info-row">
                    <div class="info-label">Tracking Number:</div>
                    <div class="info-value">
                        <strong><?php echo htmlspecialchars($order['tracking_number']); ?></strong>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Track Order:</div>
                    <div class="info-value">
                        <a href="https://www.google.com/maps/dir/?api=1" target="_blank" style="color: #667eea;">
                            Track your order online
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Notes -->
        <?php if(!empty($order['notes'])): ?>
        <div style="padding: 0 20px 20px 20px;">
            <div class="info-section">
                <h3>📝 Order Notes</h3>
                <div class="info-value">
                    <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="print-footer">
            <p>Thank you for shopping with <?php echo htmlspecialchars($order['vendor_name']); ?>!</p>
            <p>For any questions, please contact us at <?php echo htmlspecialchars($order['vendor_email']); ?> or call <?php echo htmlspecialchars($order['vendor_phone']); ?></p>
            <p>Order generated on <?php echo date('F j, Y \a\t g:i A'); ?></p>
            <p style="margin-top: 10px;">www.kekim-ecommerce.com</p>
        </div>
    </div>
    
    <script>
        // Auto print when page loads (optional - comment out if not needed)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 1000);
        // }
    </script>
</body>
</html>