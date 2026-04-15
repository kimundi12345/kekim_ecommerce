<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id == 0) {
    header("Location: products.php");
    exit();
}

// Get product details with vendor info
$product_query = $conn->query("
    SELECT p.*, 
           v.shop_name as vendor_name,
           v.phone as vendor_phone,
           v.email as vendor_email,
           v.location as vendor_location
    FROM products p
    LEFT JOIN vendors v ON p.vendor_id = v.id
    WHERE p.id = '$product_id'
");

if ($product_query->num_rows == 0) {
    echo "<div style='text-align:center; padding:50px;'>";
    echo "<h2>Product Not Found</h2>";
    echo "<p>The product you're looking for does not exist.</p>";
    echo "<a href='products.php' class='btn btn-primary'>Back to Products</a>";
    echo "</div>";
    include("../includes/footer.php");
    exit();
}

$product = $product_query->fetch_assoc();

// Get order history for this product
$order_history = $conn->query("
    SELECT oi.*, o.created_at, o.status, o.customer_name
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = '$product_id'
    ORDER BY o.created_at DESC
    LIMIT 10
");

// Calculate total sold
$total_sold = $conn->query("
    SELECT SUM(quantity) as total 
    FROM order_items 
    WHERE product_id = '$product_id'
")->fetch_assoc()['total'] ?? 0;

// Calculate total revenue
$total_revenue = $conn->query("
    SELECT SUM(quantity * price) as revenue 
    FROM order_items 
    WHERE product_id = '$product_id'
")->fetch_assoc()['revenue'] ?? 0;
?>

<style>
.product-view-container {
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

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
}

.product-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.product-image-section {
    background: white;
    border-radius: 15px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.product-image {
    max-width: 100%;
    max-height: 400px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.no-image {
    background: #f8f9fa;
    padding: 80px;
    border-radius: 10px;
    color: #999;
    font-size: 48px;
}

.product-info-section {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.product-title {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #333;
}

.product-price {
    font-size: 32px;
    font-weight: bold;
    color: #28a745;
    margin: 20px 0;
}

.stock-badge {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: bold;
    margin-bottom: 20px;
}

.stock-high {
    background: #d4edda;
    color: #155724;
}

.stock-low {
    background: #fff3cd;
    color: #856404;
}

.stock-out {
    background: #f8d7da;
    color: #721c24;
}

.info-row {
    display: flex;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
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

.vendor-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 15px;
    margin-top: 20px;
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

.section-title {
    font-size: 20px;
    font-weight: bold;
    margin: 30px 0 20px 0;
    color: #333;
    border-left: 4px solid #667eea;
    padding-left: 15px;
}

.order-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.order-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
    border-bottom: 2px solid #dee2e6;
}

.order-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
}

.order-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-shipped {
    background: #cce5ff;
    color: #004085;
}

.status-processing {
    background: #fff3cd;
    color: #856404;
}

.status-pending {
    background: #f8d7da;
    color: #721c24;
}

@media (max-width: 768px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
    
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
    
    .order-table {
        font-size: 12px;
    }
    
    .order-table th,
    .order-table td {
        padding: 8px;
    }
}
</style>

<div class="product-view-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>📦 Product Details</h1>
            <p>View complete product information and analytics</p>
        </div>
        <div class="action-buttons">
            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">✏️ Edit Product</a>
            <a href="products.php" class="btn btn-secondary">← Back to Products</a>
            <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">🗑️ Delete</a>
        </div>
    </div>
    
    <!-- Product Overview -->
    <div class="product-grid">
        <!-- Product Image -->
        <div class="product-image-section">
            <?php if(!empty($product['image'])): ?>
                <img src="../assets/images/<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php else: ?>
                <div class="no-image">
                    📦<br>
                    <span style="font-size: 14px;">No Image Available</span>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Product Information -->
        <div class="product-info-section">
            <div class="product-title"><?php echo htmlspecialchars($product['name']); ?></div>
            
            <?php
            $stock_class = 'stock-high';
            $stock_text = 'In Stock';
            if ($product['stock'] == 0) {
                $stock_class = 'stock-out';
                $stock_text = 'Out of Stock';
            } elseif ($product['stock'] <= 5) {
                $stock_class = 'stock-low';
                $stock_text = 'Low Stock';
            }
            ?>
            <div class="stock-badge <?php echo $stock_class; ?>">
                <?php echo $stock_text; ?>: <?php echo $product['stock']; ?> units
            </div>
            
            <div class="product-price">KES <?php echo number_format($product['price'], 2); ?></div>
            
            <div class="info-row">
                <div class="info-label">Product ID:</div>
                <div class="info-value">#<?php echo $product['id']; ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Category:</div>
                <div class="info-value"><?php echo htmlspecialchars($product['category'] ?? 'Uncategorized'); ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Created:</div>
                <div class="info-value"><?php echo date('F j, Y \a\t g:i A', strtotime($product['created_at'])); ?></div>
            </div>
            
            <!-- Vendor Information -->
            <div class="vendor-card">
                <h4 style="margin: 0 0 10px 0; color: #667eea;">🏪 Vendor Information</h4>
                <div class="info-row" style="border-bottom: none; padding: 5px 0;">
                    <div class="info-label">Shop Name:</div>
                    <div class="info-value"><?php echo htmlspecialchars($product['vendor_name'] ?? 'Unknown'); ?></div>
                </div>
                <?php if(!empty($product['vendor_phone'])): ?>
                <div class="info-row" style="border-bottom: none; padding: 5px 0;">
                    <div class="info-label">Phone:</div>
                    <div class="info-value"><?php echo htmlspecialchars($product['vendor_phone']); ?></div>
                </div>
                <?php endif; ?>
                <?php if(!empty($product['vendor_email'])): ?>
                <div class="info-row" style="border-bottom: none; padding: 5px 0;">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?php echo htmlspecialchars($product['vendor_email']); ?></div>
                </div>
                <?php endif; ?>
                <?php if(!empty($product['vendor_location'])): ?>
                <div class="info-row" style="border-bottom: none; padding: 5px 0;">
                    <div class="info-label">Location:</div>
                    <div class="info-value"><?php echo htmlspecialchars($product['vendor_location']); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Units Sold</div>
            <div class="stat-number" style="color: #28a745;"><?php echo number_format($total_sold); ?></div>
            <small>Lifetime sales</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-number" style="color: #667eea;">KES <?php echo number_format($total_revenue, 2); ?></div>
            <small>From all orders</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Current Stock</div>
            <div class="stat-number" style="color: <?php echo $product['stock'] == 0 ? '#dc3545' : '#28a745'; ?>;"><?php echo number_format($product['stock']); ?></div>
            <small>Units available</small>
        </div>
        <div class="stat-card">
            <div class="stat-label">Product Status</div>
            <div class="stat-number" style="color: <?php echo $product['stock'] > 0 ? '#28a745' : '#dc3545'; ?>;">
                <?php echo $product['stock'] > 0 ? 'Active' : 'Inactive'; ?>
            </div>
            <small><?php echo $product['stock'] > 0 ? 'Available for purchase' : 'Out of stock'; ?></small>
        </div>
    </div>
    
    <!-- Order History -->
    <div class="section-title">📋 Recent Orders</div>
    <?php if($order_history && $order_history->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="order-table">
                <thead>
                     ox
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </thead>
                    <tbody>
                        <?php while($order = $order_history->fetch_assoc()): 
                            $status_class = '';
                            switch($order['status']) {
                                case 'delivered':
                                    $status_class = 'status-delivered';
                                    break;
                                case 'shipped':
                                    $status_class = 'status-shipped';
                                    break;
                                case 'processing':
                                    $status_class = 'status-processing';
                                    break;
                                default:
                                    $status_class = 'status-pending';
                            }
                        ?>
                             <tr>
                                <td>#<?php echo $order['order_id']; ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></td>
                                <td><?php echo $order['quantity']; ?></td>
                                <td>KES <?php echo number_format($order['price'], 2); ?></td>
                                <td>KES <?php echo number_format($order['quantity'] * $order['price'], 2); ?></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="background: white; border-radius: 10px; padding: 40px; text-align: center;">
                <p style="color: #999;">No orders have been placed for this product yet.</p>
            </div>
        <?php endif; ?>
        
        <!-- Quick Actions -->
        <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">✏️ Edit Product</a>
            <a href="products.php" class="btn btn-secondary">View All Products</a>
            <a href="../customer/shop.php?product=<?php echo $product['id']; ?>" class="btn btn-info" target="_blank">👁️ View on Store</a>
        </div>
        
    </div>
    
    <?php include("../includes/footer.php"); ?>