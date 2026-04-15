<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// FILTER LOGIC
$where = "WHERE status='success'";

// DEFAULT RANGE
$start_date = null;
$end_date = null;

// PRESET FILTERS
if(isset($_GET['filter'])){
    if($_GET['filter'] == 'today'){
        $where .= " AND created_at >= CURDATE() 
            AND created_at < CURDATE() + INTERVAL 1 DAY";
    }
    elseif($_GET['filter'] == 'week'){
        $where .= " AND YEARWEEK(created_at,1) = YEARWEEK(CURDATE(),1)";
    }
    elseif($_GET['filter'] == 'month'){
        $where .= " AND MONTH(created_at) = MONTH(CURDATE()) 
                    AND YEAR(created_at) = YEAR(CURDATE())";
    }
}

// CUSTOM DATE RANGE
if(!empty($_GET['start_date']) && !empty($_GET['end_date'])){
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];
    $where .= " AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'";
}

// SUMMARY STATISTICS
$total_sales = $conn->query("SELECT SUM(amount) as total FROM transactions $where")
                    ->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='delivered'")->fetch_assoc()['total'] ?? 0;
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
$total_vendors = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'] ?? 0;

// Get pending orders
$pending_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='pending'")->fetch_assoc()['total'] ?? 0;

// Get total customers - FIXED: Check if table exists first
$total_customers = 0;
$check_customers = $conn->query("SHOW TABLES LIKE 'customers'");
if($check_customers && $check_customers->num_rows > 0) {
    $total_customers = $conn->query("SELECT COUNT(*) as total FROM customers")->fetch_assoc()['total'] ?? 0;
}

// SALES TREND
$current_data = $conn->query("
    SELECT DATE(created_at) as date, SUM(amount) as total
    FROM transactions
    $where
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");

$dates = [];
$current_sales = [];
$previous_sales = [];

// DETERMINE PERIOD DIFFERENCE
$diff_days = 7; // default
if($start_date && $end_date){
    $diff_days = max(1, (strtotime($end_date) - strtotime($start_date)) / (60*60*24));
}

if($current_data) {
    while($row = $current_data->fetch_assoc()){
        $dates[] = $row['date'];
        $current_sales[] = (float)$row['total'];

        // dynamic previous period
        $prev_date = date('Y-m-d', strtotime($row['date']." -$diff_days days"));

        $prev = $conn->query("
            SELECT SUM(amount) as total
            FROM transactions
            WHERE DATE(created_at) = '$prev_date'
            AND status='success'
        ")->fetch_assoc()['total'] ?? 0;

        $previous_sales[] = (float)$prev;
    }
}

// PRODUCT ANALYTICS (ONLY COMPLETED ORDERS)
$product_data = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status='delivered'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 5
");

$product_names = [];
$product_sales = [];

if($product_data) {
    while($row = $product_data->fetch_assoc()){
        $product_names[] = $row['name'];
        $product_sales[] = (int)$row['total_sold'];
    }
}

// VENDOR PERFORMANCE
$vendor_performance = $conn->query("
    SELECT v.shop_name, COUNT(o.id) as order_count, SUM(o.total) as total_sales
    FROM vendors v
    LEFT JOIN orders o ON v.id = o.vendor_id AND o.status='delivered'
    GROUP BY v.id
    ORDER BY total_sales DESC
    LIMIT 5
");

// Generate AI Insights
$insights = [];

// Sales insights
if($total_sales > 0) {
    $avg_order = $total_orders > 0 ? $total_sales / $total_orders : 0;
    $insights[] = "💰 Total Revenue: KES " . number_format($total_sales, 2) . " from " . $total_orders . " orders. Average order value: KES " . number_format($avg_order, 2);
} else {
    $insights[] = "💰 No sales data available for the selected period.";
}

// Compare with previous period
if(!empty($current_sales) && !empty($previous_sales)) {
    $current_total = array_sum($current_sales);
    $previous_total = array_sum($previous_sales);
    if($previous_total > 0) {
        $percent_change = (($current_total - $previous_total) / $previous_total) * 100;
        if($percent_change > 0) {
            $insights[] = "📈 Sales increased by " . number_format($percent_change, 1) . "% compared to previous period. Great growth!";
        } elseif($percent_change < 0) {
            $insights[] = "📉 Sales decreased by " . number_format(abs($percent_change), 1) . "% compared to previous period. Consider marketing campaigns.";
        } else {
            $insights[] = "📊 Sales are stable compared to previous period.";
        }
    } else {
        $insights[] = "📊 No previous period data available for comparison.";
    }
}

// Top product insight
if(!empty($product_names)) {
    $insights[] = "🏆 Best selling product: " . $product_names[0] . " with " . $product_sales[0] . " units sold.";
} else {
    $insights[] = "🏆 No product sales data available yet. Start selling to see top products!";
}

// Vendor insight
if($vendor_performance && $vendor_performance->num_rows > 0) {
    $top_vendor = $vendor_performance->fetch_assoc();
    $insights[] = "👥 Top performing vendor: " . $top_vendor['shop_name'] . " with KES " . number_format($top_vendor['total_sales'] ?? 0, 2) . " in sales.";
    $vendor_performance->data_seek(0); // Reset pointer
} else {
    $insights[] = "👥 No vendor sales data available yet.";
}

// Stock insights
$low_stock = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock <= 5")->fetch_assoc()['count'] ?? 0;
if($low_stock > 0) {
    $insights[] = "⚠️ " . $low_stock . " products are running low on stock. Consider restocking soon.";
}

// Pending orders insight
if($pending_orders > 0) {
    $insights[] = "📋 " . $pending_orders . " orders are pending. Process them to ensure customer satisfaction.";
} else {
    $insights[] = "📋 No pending orders. All orders have been processed!";
}

// Customer insight
if($total_customers > 0) {
    $insights[] = "👥 You have " . $total_customers . " registered customers. Keep them engaged with promotions!";
} else {
    $insights[] = "👥 Customer registration system is not active. Consider implementing it to grow your user base.";
}

// Default insight if no data
if(empty($insights)) {
    $insights[] = "📊 No data available yet. Start selling to see insights!";
}
?>

<style>
.reports-container {
    max-width: 1400px;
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
}

.filter-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

.btn {
    padding: 8px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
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
    text-transform: uppercase;
    letter-spacing: 1px;
}

.chart-container {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.chart-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
    color: #333;
    text-align: center;
}

.insights-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
    padding: 30px;
    margin: 30px 0;
    border-left: 4px solid #667eea;
}

.insights-container h3 {
    margin: 0 0 20px 0;
    color: #333;
}

.insight-item {
    padding: 10px 0;
    border-bottom: 1px solid #dee2e6;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.insight-item:last-child {
    border-bottom: none;
}

.insight-icon {
    font-size: 20px;
}

.download-btn {
    display: inline-block;
    background: #dc3545;
    color: white;
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 20px;
    transition: all 0.3s;
}

.download-btn:hover {
    background: #c82333;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<div class="reports-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>📊 Reports & Analytics</h1>
        <p>Monitor your marketplace performance and make data-driven decisions</p>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" style="text-align:center;">
            <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <input type="date" name="start_date" value="<?php echo $start_date; ?>" style="padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                <span>to</span>
                <input type="date" name="end_date" value="<?php echo $end_date; ?>" style="padding: 8px; border: 1px solid #ddd; border-radius: 5px;">
                <button type="submit" class="btn btn-primary">Apply Date Range</button>
            </div>
        </form>
        
        <div class="filter-buttons">
            <a href="?filter=today" class="btn btn-secondary">Today</a>
            <a href="?filter=week" class="btn btn-secondary">This Week</a>
            <a href="?filter=month" class="btn btn-secondary">This Month</a>
            <a href="reports.php" class="btn btn-secondary">All Time</a>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Sales</div>
            <div class="stat-number" style="color: #28a745;">KES <?php echo number_format($total_sales, 2); ?></div>
            <small>From completed transactions</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-number" style="color: #007bff;"><?php echo number_format($total_orders); ?></div>
            <small>Delivered orders</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Pending Orders</div>
            <div class="stat-number" style="color: #ffc107;"><?php echo number_format($pending_orders); ?></div>
            <small>Awaiting processing</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-number" style="color: #6f42c1;"><?php echo number_format($total_products); ?></div>
            <small>In marketplace</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Total Vendors</div>
            <div class="stat-number" style="color: #fd7e14;"><?php echo number_format($total_vendors); ?></div>
            <small>Active sellers</small>
        </div>
        
        <?php if($total_customers > 0): ?>
        <div class="stat-card">
            <div class="stat-label">Total Customers</div>
            <div class="stat-number" style="color: #20c997;"><?php echo number_format($total_customers); ?></div>
            <small>Registered users</small>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sales Trend Chart -->
    <?php if(!empty($dates) && !empty($current_sales)): ?>
    <div class="chart-container">
        <div class="chart-title">📈 Sales Trend Comparison</div>
        <canvas id="salesChart" style="max-height: 400px;"></canvas>
    </div>
    <?php else: ?>
    <div class="chart-container">
        <div class="chart-title">📈 Sales Trend</div>
        <p style="text-align: center; color: #999; padding: 50px;">No sales data available for selected period</p>
    </div>
    <?php endif; ?>
    
    <!-- Product Analytics Chart -->
    <?php if(!empty($product_names) && !empty($product_sales)): ?>
    <div class="chart-container">
        <div class="chart-title">📦 Top Selling Products</div>
        <canvas id="productChart" style="max-height: 400px;"></canvas>
    </div>
    <?php else: ?>
    <div class="chart-container">
        <div class="chart-title">📦 Top Selling Products</div>
        <p style="text-align: center; color: #999; padding: 50px;">No product sales data available yet</p>
    </div>
    <?php endif; ?>
    
    <!-- Vendor Performance Table -->
    <?php if($vendor_performance && $vendor_performance->num_rows > 0): ?>
    <div class="chart-container">
        <div class="chart-title">👥 Top Performing Vendors</div>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; text-align: left;">Vendor</th>
                    <th style="padding: 12px; text-align: center;">Orders</th>
                    <th style="padding: 12px; text-align: right;">Total Sales</th>
                 </tr>
            </thead>
            <tbody>
                <?php while($vendor = $vendor_performance->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;"><?php echo htmlspecialchars($vendor['shop_name']); ?></td>
                    <td style="padding: 12px; text-align: center;"><?php echo $vendor['order_count']; ?></td>
                    <td style="padding: 12px; text-align: right; color: #28a745; font-weight: bold;">
                        KES <?php echo number_format($vendor['total_sales'] ?? 0, 2); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    
    <!-- AI Insights -->
    <div class="insights-container">
        <h3>🤖 AI Business Insights</h3>
        <?php foreach($insights as $insight): ?>
            <div class="insight-item">
                <span class="insight-icon">📊</span>
                <span><?php echo $insight; ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Download Report -->
    <div style="text-align: center;">
        <a href="report_pdf.php?start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>&filter=<?php echo $_GET['filter'] ?? ''; ?>" 
           target="_blank" 
           class="download-btn">
            📄 Download Full Report (PDF)
        </a>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
<?php if(!empty($dates) && !empty($current_sales)): ?>
// SALES COMPARISON CHART
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'Current Period',
                data: <?php echo json_encode($current_sales); ?>,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Previous Period',
                data: <?php echo json_encode($previous_sales); ?>,
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255,193,7,0.1)',
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': KES ' + context.raw.toFixed(2);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Sales Amount (KES)'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Date'
                }
            }
        }
    }
});
<?php endif; ?>

<?php if(!empty($product_names) && !empty($product_sales)): ?>
// PRODUCT CHART
new Chart(document.getElementById('productChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($product_names); ?>,
        datasets: [{
            label: 'Units Sold',
            data: <?php echo json_encode($product_sales); ?>,
            backgroundColor: 'rgba(255, 193, 7, 0.6)',
            borderColor: '#ffc107',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.raw + ' units';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Units Sold'
                }
            }
        }
    }
});
<?php endif; ?>


</script>
<?php include("ai_insights.php"); ?>

<h3 style="text-align:center; margin-top:40px;">🤖 AI Insights</h3>
<div style="max-width:700px; margin:auto; background:#f8f9fa; padding:20px; border-radius:10px;">
    <?php foreach($insights as $insight): ?>
        <p><?php echo $insight; ?></p>
    <?php endforeach; ?>
</div>


<?php include("../includes/footer.php"); ?>

