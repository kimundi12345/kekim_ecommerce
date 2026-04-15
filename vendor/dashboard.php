<?php
session_start(); // Make sure session is started
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Get vendor info
$vendor_info = $conn->query("SELECT shop_name FROM vendors WHERE id = '$vendor_id'")->fetch_assoc();

// NEW ORDERS (unseen) - Fixed query
$new_orders = $conn->query("
    SELECT o.*, COUNT(oi.id) as item_count 
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    WHERE o.vendor_id = '$vendor_id' AND o.status = 'pending'
    GROUP BY o.id
    ORDER BY o.created_at DESC
");

// Total products count
$products_count = $conn->query("
    SELECT COUNT(*) as total FROM products 
    WHERE vendor_id='$vendor_id'
")->fetch_assoc()['total'];

// Active products (with stock > 0)
$active_products = $conn->query("
    SELECT COUNT(*) as total FROM products 
    WHERE vendor_id='$vendor_id' AND stock > 0
")->fetch_assoc()['total'];

// Total orders count
$orders_count = $conn->query("
    SELECT COUNT(*) as total FROM orders 
    WHERE vendor_id='$vendor_id'
")->fetch_assoc()['total'];

// Total revenue
$total_revenue = $conn->query("
    SELECT SUM(total) as revenue FROM orders 
    WHERE vendor_id='$vendor_id' AND status = 'delivered'
")->fetch_assoc()['revenue'];

// Pending orders count
$pending_orders = $conn->query("
    SELECT COUNT(*) as total FROM orders 
    WHERE vendor_id='$vendor_id' AND status = 'pending'
")->fetch_assoc()['total'];

// Sales per product
$sales_data = $conn->query("
    SELECT p.name, COALESCE(SUM(oi.quantity), 0) as total_sold
    FROM products p
    LEFT JOIN order_items oi ON oi.product_id = p.id
    WHERE p.vendor_id = '$vendor_id'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 10
");

$labels = [];
$data = [];

while($row = $sales_data->fetch_assoc()){
    $labels[] = $row['name'];
    $data[] = (int)$row['total_sold'];
}

// LOW STOCK QUERY
$low_stock = $conn->query("
    SELECT * FROM products 
    WHERE vendor_id='$vendor_id' AND stock <= 5 AND stock > 0
    ORDER BY stock ASC
");

// OUT OF STOCK products
$out_of_stock = $conn->query("
    SELECT COUNT(*) as total FROM products 
    WHERE vendor_id='$vendor_id' AND stock = 0
")->fetch_assoc()['total'];

// Recent orders (last 5)
$recent_orders = $conn->query("
    SELECT o.*, COUNT(oi.id) as item_count 
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE o.vendor_id = '$vendor_id'
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 5
");
?>

<style>
.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card h3 {
    margin: 0 0 10px 0;
    color: #555;
    font-size: 16px;
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-link {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 15px;
    background: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 14px;
}

.stat-link:hover {
    background: #0056b3;
}

.notification-badge {
    background: #dc3545;
    color: white;
    border-radius: 50%;
    padding: 2px 8px;
    font-size: 12px;
    margin-left: 5px;
}

.alert-warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    margin: 10px 0;
    border-radius: 5px;
}

.alert-danger {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
    padding: 15px;
    margin: 10px 0;
    border-radius: 5px;
}

.alert-success {
    background: #d4edda;
    border-left: 4px solid #28a745;
    padding: 15px;
    margin: 10px 0;
    border-radius: 5px;
}
</style>

<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <!-- Welcome Message -->
    <div class="alert-success" style="margin-bottom: 20px;">
        <h2 style="margin: 0;">Welcome back, <?php echo htmlspecialchars($vendor_info['shop_name']); ?>! 🏪</h2>
        <p style="margin: 5px 0 0 0;">Here's what's happening with your store today.</p>
    </div>

    <!-- New Orders Alert -->
    <?php if($new_orders->num_rows > 0): ?>
        <div class="alert-warning">
            <strong> New Orders Alert!</strong>
            <p>You have <?php echo $new_orders->num_rows; ?> new order(s) waiting for your attention.</p>
            <a href="view_orders.php?filter=pending" style="color: #dddbd5;">View Orders →</a>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <h3 > Total Products</h3>
            <div class="stat-number" style="color:green;"><?php echo $products_count; ?></div>
            <small>Active: <?php echo $active_products; ?></small>
            <br>
            <a href="my_products.php" class="stat-link">Manage Products</a>
        </div>

        <div class="stat-card">
            <h3>🛒 Total Orders</h3>
            <div class="stat-number" style="color:green;"><?php echo $orders_count; ?></div>
            <?php if($pending_orders > 0): ?>
                <small>Pending: <?php echo $pending_orders; ?></small>
            <?php endif; ?>
            <br>
            <a href="view_orders.php" class="stat-link">View Orders</a>
        </div>

        <div class="stat-card">
            <h3> Total Revenue</h3>
            <div class="stat-number" style="color:green;">KES <?php echo number_format($total_revenue ?? 0, 2); ?></div>
            <small>From delivered orders</small>
            <br>
            <a href="sales_report.php" class="stat-link">View Report</a>
        </div>

        <div class="stat-card">
            <h3>⚠️ Stock Alerts</h3>
            <div class="stat-number" style="color:red;"><?php echo $low_stock->num_rows; ?></div>
            <small>Low stock items</small>
            <?php if($out_of_stock > 0): ?>
                <br><small style="color: red;"><?php echo $out_of_stock; ?> out of stock</small>
            <?php endif; ?>
            <br>
            <a href="low_stock.php" class="stat-link">View Alerts</a>
        </div>
    </div>

    <!-- Low Stock Alerts Details -->
    <?php if($low_stock->num_rows > 0): ?>
        <h3 style="margin-top: 30px;">⚠️ Low Stock Items (Stock ≤ 5)</h3>
        <div style="background: #f8d7da; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #dc3545;">
                        <th style="text-align: left; padding: 8px;">Product</th>
                        <th style="text-align: left; padding: 8px;">Current Stock</th>
                        <th style="text-align: left; padding: 8px;">Status</th>
                        <th style="text-align: left; padding: 8px;">#</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $low_stock->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 8px;"><?php echo htmlspecialchars($product['name']); ?></td>
                            <td style="padding: 8px;">
                                <strong style="color: <?php echo $product['stock'] <= 2 ? 'red' : 'orange'; ?>">
                                    <?php echo $product['stock']; ?> units
                                </strong>
                            </td>
                            <td style="padding: 8px;">
                                <?php if($product['stock'] <= 2): ?>
                                    <span style="color: red;">⚠️ Critical</span>
                                <?php else: ?>
                                    <span style="color: orange;">⚠️ Low</span>
                                <?php endif; ?>
                            </td>
                            
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Recent Orders -->
    <h3 style="margin-top: 30px;">📋 Recent Orders</h3>
    <?php if($recent_orders->num_rows > 0): ?>
        <div style="background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                        <th style="padding: 12px; text-align: left;">Order #</th>
                        <th style="padding: 12px; text-align: left;">Date</th>
                        <th style="padding: 12px; text-align: left;">Items</th>
                        <th style="padding: 12px; text-align: left;">Total</th>
                        <th style="padding: 12px; text-align: left;">Status</th>
                        <th style="padding: 12px; text-align: left;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = $recent_orders->fetch_assoc()): 
                        $status_colors = [
                            'pending' => '#ffc107',
                            'processing' => '#17a2b8',
                            'shipped' => '#007bff',
                            'delivered' => '#28a745',
                            'cancelled' => '#dc3545'
                        ];
                        $status_color = $status_colors[$order['status']] ?? '#6c757d';
                    ?>
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 12px;">#<?php echo $order['id']; ?></td>
                            <td style="padding: 12px;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td style="padding: 12px;"><?php echo $order['item_count']; ?> item(s)</td>
                            <td style="padding: 12px;">KES <?php echo number_format($order['total'], 2); ?></td>
                            <td style="padding: 12px;">
                                <span style="background: <?php echo $status_color; ?>; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px;">
                                <a href="order_details.php?id=<?php echo $order['id']; ?>" style="color: #0f1410;">View Details →</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 10px; text-align: right;">
            <a href="view_orders.php" style="color: #cdd7e0;">View All Orders →</a>
        </div>
    <?php else: ?>
        <p>No orders yet.</p>
    <?php endif; ?>

    <!-- Sales Chart -->
    <?php if(!empty($labels) && !empty($data)): ?>
        <h3 style="margin-top: 40px;"> Top Selling Products</h3>
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <canvas id="salesChart" style="max-height: 400px;"></canvas>
        </div>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div style="margin-top: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <a href="add_product.php" style="background: #28a745; color: white; padding: 12px; text-align: center; text-decoration: none; border-radius: 5px;">
            ➕ Add New Product
        </a>
        <a href="my_products.php" style="background: #17a2b8; color: white; padding: 12px; text-align: center; text-decoration: none; border-radius: 5px;">
             Manage Products
        </a>
        <a href="view_orders.php" style="background: #ffc107; color: white; padding: 12px; text-align: center; text-decoration: none; border-radius: 5px;">
            🛒 View Orders
        </a>
        <a href="sales_report.php" style="background: #6c757d; color: white; padding: 12px; text-align: center; text-decoration: none; border-radius: 5px;">
            📈 Sales Report
        </a>
        <a href="profile.php" style="background: #007bff; color: white; padding: 12px; text-align: center; text-decoration: none; border-radius: 5px;">
            👤 Store Settings
        </a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php if(!empty($labels) && !empty($data)): ?>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Units Sold',
            data: <?php echo json_encode($data); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: { 
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Units Sold'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Products'
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
            }
        }
    }
});
</script>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>