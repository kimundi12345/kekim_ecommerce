<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get admin info - FIXED: using 'name' instead of 'username'
$admin_info = $conn->query("SELECT name FROM admin WHERE id = '" . $_SESSION['admin_id'] . "'")->fetch_assoc();

// Get dashboard statistics
$vendors_count = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'];
$products_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders_count = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// FIXED: Count unique customers by name from orders table
$customers_count = $conn->query("SELECT COUNT(DISTINCT customer_name) as total FROM orders WHERE customer_name IS NOT NULL AND customer_name != ''")->fetch_assoc()['total'] ?? 0;

// Get pending vendor approvals (if you have approval system)
$pending_vendors = $conn->query("SELECT COUNT(*) as total FROM vendors WHERE status = 'pending'")->fetch_assoc()['total'];

// Get recent orders
$recent_orders = $conn->query("
    SELECT o.*, v.shop_name 
    FROM orders o
    JOIN vendors v ON o.vendor_id = v.id
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Get today's sales
$today_sales = $conn->query("
    SELECT SUM(total) as total, COUNT(*) as count 
    FROM orders 
    WHERE DATE(created_at) = CURDATE() AND status = 'delivered'
")->fetch_assoc();

// Get current month sales
$month_sales = $conn->query("
    SELECT SUM(total) as total, COUNT(*) as count 
    FROM orders 
    WHERE MONTH(created_at) = MONTH(CURDATE()) 
    AND YEAR(created_at) = YEAR(CURDATE())
    AND status = 'delivered'
")->fetch_assoc();

// Get top vendors by sales
$top_vendors = $conn->query("
    SELECT v.shop_name, COUNT(o.id) as order_count, SUM(o.total) as total_sales
    FROM vendors v
    LEFT JOIN orders o ON v.id = o.vendor_id AND o.status = 'delivered'
    GROUP BY v.id
    ORDER BY total_sales DESC
    LIMIT 5
");

// Get recent vendor registrations
$recent_vendors = $conn->query("
    SELECT id, shop_name, email, phone, created_at 
    FROM vendors 
    ORDER BY created_at DESC 
    LIMIT 5
");
?>

<style>
.admin-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.welcome-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.welcome-section h1 {
    margin: 0 0 10px 0;
}

.welcome-section p {
    margin: 0;
    opacity: 0.9;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
}

.stat-card.primary::before { background: #007bff; }
.stat-card.success::before { background: #28a745; }
.stat-card.warning::before { background: #ffc107; }
.stat-card.info::before { background: #17a2b8; }
.stat-card.danger::before { background: #dc3545; }

.stat-number {
    font-size: 36px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stat-link {
    display: inline-block;
    margin-top: 15px;
    color: #bbc9d8;
    text-decoration: none;
    font-weight: bold;
}

.stat-link:hover {
    text-decoration: underline;
}

.section-title {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #333;
    border-left: 4px solid #667eea;
    padding-left: 15px;
}

.data-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.data-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-weight: bold;
    color: #555;
}

.data-table td {
    padding: 12px;
    border-top: 1px solid #eee;
}

.data-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
}

.status-processing {
    background: #cce5ff;
    color: #004085;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 30px 0;
}

.action-btn {
    background: white;
    border: 1px solid #ddd;
    padding: 15px;
    text-align: center;
    text-decoration: none;
    color: #333;
    border-radius: 8px;
    transition: all 0.3s;
    display: block;
}

.action-btn:hover {
    background: #dee0e7;
    color: white;
    border-color: #667eea;
    transform: translateY(-2px);
}

.action-icon {
    font-size: 24px;
    margin-bottom: 10px;
    display: block;
}

.two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

@media (max-width: 768px) {
    .two-columns {
        grid-template-columns: 1fr;
    }
}

.revenue-positive {
    color: #28a745;
    font-weight: bold;
}

.revenue-negative {
    color: #dc3545;
}
</style>

<div class="admin-container">
    
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1>Welcome back, <?php echo htmlspecialchars($admin_info['name'] ?? 'Admin'); ?>! 👋</h1>
        <p>Here's what's happening with your marketplace today.</p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-label">Total Vendors</div>
            <div class="stat-number" style="color:red;"><?php echo $vendors_count; ?></div>
            <?php if($pending_vendors > 0): ?>
                <small style="color: #ffc107;"><?php echo $pending_vendors; ?> pending approval</small>
            <?php endif; ?>
            <a href="vendors.php" class="stat-link">Manage Vendors →</a>
        </div>
        
        <div class="stat-card success">
            <div class="stat-label">Total Products</div>
            <div class="stat-number" style="color:red;"><?php echo $products_count; ?></div>
            <a href="products.php" class="stat-link">Manage Products →</a>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-label">Total Orders</div>
            <div class="stat-number" style="color:red;"><?php echo $orders_count; ?></div>
            <a href="orders.php" class="stat-link">View Orders →</a>
        </div>
        
        <div class="stat-card info">
            <div class="stat-label" >Total Customers</div>
            <div class="stat-number" style="color:red;"><?php echo $customers_count; ?></div>
            <a href="view_customers.php" class="stat-link">View Customers →</a>
        </div>
    </div>
    
    <!-- Today & Month Sales -->
    <div class="two-columns">
        <div class="stat-card">
            <div class="stat-label">Today's Sales</div>
            <div class="stat-number revenue-positive">KES <?php echo number_format($today_sales['total'] ?? 0, 2); ?></div>
            <div><?php echo $today_sales['count'] ?? 0; ?> orders today</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">This Month's Sales</div>
            <div class="stat-number revenue-positive">KES <?php echo number_format($month_sales['total'] ?? 0, 2); ?></div>
            <div><?php echo $month_sales['count'] ?? 0; ?> orders this month</div>
        </div>
    </div>
    
    <!-- Recent Orders & Top Vendors -->
    <div class="two-columns">
        <!-- Recent Orders -->
        <div>
            <div class="section-title">📋 Recent Orders</div>
            <?php if($recent_orders && $recent_orders->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Vendor</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($order = $recent_orders->fetch_assoc()): 
                            $status_class = '';
                            switch($order['status']) {
                                case 'delivered':
                                    $status_class = 'status-delivered';
                                    break;
                                case 'processing':
                                    $status_class = 'status-processing';
                                    break;
                                case 'pending':
                                    $status_class = 'status-pending';
                                    break;
                                default:
                                    $status_class = '';
                            }
                        ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['shop_name']); ?></td>
                                <td class="revenue-positive">KES <?php echo number_format($order['total'], 2); ?></td>
                                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><?php echo date('M d, H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div style="margin-top: 10px; text-align: right;">
                    <a href="orders.php" class="stat-link">View All Orders →</a>
                </div>
            <?php else: ?>
                <p>No orders yet.</p>
            <?php endif; ?>
        </div>
        
        <!-- Top Vendors -->
        <div>
            <div class="section-title">🏆 Top Vendors by Sales</div>
            <?php if($top_vendors && $top_vendors->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Orders</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($vendor = $top_vendors->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vendor['shop_name']); ?></td>
                                <td><?php echo $vendor['order_count']; ?></td>
                                <td class="revenue-positive">KES <?php echo number_format($vendor['total_sales'] ?? 0, 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <div style="margin-top: 10px; text-align: right;">
                    <a href="vendors.php" class="stat-link">View All Vendors →</a>
                </div>
            <?php else: ?>
                <p>No vendor sales data yet.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Vendor Registrations -->
    <div>
        <div class="section-title">🆕 Recent Vendor Registrations</div>
        <?php if($recent_vendors && $recent_vendors->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Shop Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($vendor = $recent_vendors->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($vendor['shop_name']); ?></td>
                            <td><?php echo htmlspecialchars($vendor['email']); ?></td>
                            <td><?php echo htmlspecialchars($vendor['phone']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($vendor['created_at'])); ?></td>
                            <td>
                                <a href="view_vendor.php?id=<?php echo $vendor['id']; ?>" style="color: #c8cfd6;">View →</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No vendors registered yet.</p>
        <?php endif; ?>
    </div>
    
    <!-- Quick Actions -->
    <div class="section-title" style="margin-top: 30px;">⚡ Quick Actions</div>
    <div class="quick-actions">
        <a href="vendors.php" class="action-btn">
            <span class="action-icon">👥</span>
            Manage Vendors
        </a>
        <a href="products.php" class="action-btn">
            <span class="action-icon">📦</span>
            Manage Products
        </a>
        <a href="orders.php" class="action-btn">
            <span class="action-icon">🛒</span>
            View Orders
        </a>
        <a href="transactions.php" class="action-btn">
            <span class="action-icon">💰</span>
            Transactions
        </a>
        <a href="reports.php" class="action-btn">
            <span class="action-icon">📊</span>
            View Reports
        </a>
        <a href="messages.php" class="action-btn">
            <span class="action-icon">💬</span>
            Messages
        </a>
        <a href="register_admin.php" class="action-btn">
            <span class="action-icon">👨‍💼</span>
            Register Admin
        </a>
        <a href="/kekim_ecommerce/vendor/register.php" class="action-btn">
            <span class="action-icon">🏪</span>
            Register Vendor
        </a>
        <a href="settings.php" class="action-btn">
            <span class="action-icon">⚙️</span>
            Settings
        </a>
        <a href="logout.php" class="action-btn" style="color: #dc3545;">
            <span class="action-icon">🚪</span>
            Logout
        </a>
    </div>
    
</div>

<?php include("../includes/footer.php"); ?>