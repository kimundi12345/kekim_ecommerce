<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Get vendor info
$vendor_info = $conn->query("SELECT shop_name FROM vendors WHERE id = '$vendor_id'")->fetch_assoc();

// Date range filter
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Daily sales for selected period
$daily_sales = $conn->query("
    SELECT DATE(created_at) as date, 
           SUM(total) as daily_total, 
           COUNT(*) as order_count
    FROM orders 
    WHERE vendor_id='$vendor_id' 
      AND status='delivered'
      AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");

// Monthly sales
$monthly_sales = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
           SUM(total) as monthly_total, 
           COUNT(*) as order_count
    FROM orders 
    WHERE vendor_id='$vendor_id' 
      AND status='delivered'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
");

// Check if order_items has price column, if not use product price
$has_price_column = false;
$check_column = $conn->query("SHOW COLUMNS FROM order_items LIKE 'price'");
if($check_column && $check_column->num_rows > 0) {
    $has_price_column = true;
}

// Top selling products - FIXED (removed oi.price)
$top_products = $conn->query("
    SELECT p.name, 
           SUM(oi.quantity) as total_sold,
           SUM(oi.quantity * p.price) as total_revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE p.vendor_id = '$vendor_id' 
      AND o.status = 'delivered'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 10
");

// Total summary
$summary = $conn->query("
    SELECT 
        COUNT(*) as total_orders,
        SUM(total) as total_revenue,
        AVG(total) as avg_order_value,
        COUNT(DISTINCT DATE(created_at)) as active_days
    FROM orders 
    WHERE vendor_id='$vendor_id' 
      AND status='delivered'
")->fetch_assoc();

// Current month sales
$current_month = $conn->query("
    SELECT SUM(total) as monthly_total, COUNT(*) as monthly_orders
    FROM orders 
    WHERE vendor_id='$vendor_id' 
      AND status='delivered'
      AND MONTH(created_at) = MONTH(CURRENT_DATE())
      AND YEAR(created_at) = YEAR(CURRENT_DATE())
")->fetch_assoc();

// Prepare chart data
$daily_labels = [];
$daily_totals = [];
$daily_counts = [];

if($daily_sales) {
    while($row = $daily_sales->fetch_assoc()) {
        $daily_labels[] = date('M d', strtotime($row['date']));
        $daily_totals[] = (float)$row['daily_total'];
        $daily_counts[] = (int)$row['order_count'];
    }
}

$monthly_labels = [];
$monthly_totals = [];
$monthly_counts = [];

if($monthly_sales) {
    while($row = $monthly_sales->fetch_assoc()) {
        $monthly_labels[] = date('M Y', strtotime($row['month'] . '-01'));
        $monthly_totals[] = (float)$row['monthly_total'];
        $monthly_counts[] = (int)$row['order_count'];
    }
}
?>

<style>
.sales-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s;
}

.summary-card:hover {
    transform: translateY(-5px);
}

.summary-card h3 {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
    text-transform: uppercase;
}

.summary-number {
    font-size: 32px;
    font-weight: bold;
    color: #667eea;
    margin: 10px 0;
}

.summary-label {
    font-size: 12px;
    color: #999;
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
}

.date-filter {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: flex-end;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 150px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.filter-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.btn-filter {
    padding: 8px 20px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-filter:hover {
    background: #5a67d8;
}

.products-table {
    width: 100%;
    border-collapse: collapse;
}

.products-table th,
.products-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.products-table th {
    background: #f8f9fa;
    font-weight: bold;
    color: #555;
}

.products-table tr:hover {
    background: #f8f9fa;
}

.revenue-positive {
    color: #28a745;
    font-weight: bold;
}

.download-btn {
    background: #28a745;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    margin-bottom: 20px;
}

.download-btn:hover {
    background: #218838;
}

@media (max-width: 768px) {
    .filter-form {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
    
    .products-table {
        font-size: 12px;
    }
    
    .products-table th,
    .products-table td {
        padding: 8px;
    }
}
</style>

<div class="sales-container">
    
    <h2>Sales Report</h2>
    <p>Store: <strong><?php echo htmlspecialchars($vendor_info['shop_name']); ?></strong></p>
    
    <!-- Date Filter -->
    <div class="date-filter">
        <form method="GET" action="" class="filter-form">
            <div class="filter-group">
                <label>From Date</label>
                <input type="date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="filter-group">
                <label>To Date</label>
                <input type="date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <div class="filter-group">
                <button type="submit" class="btn-filter">Apply Filter</button>
            </div>
            <div class="filter-group">
                <a href="sales_report.php" class="btn-filter" style="background: #6c757d; text-decoration: none;">Reset</a>
            </div>
        </form>
    </div>
    
    <!-- Summary Cards -->
    <div class="summary-cards">
        <div class="summary-card">
            <h3>Total Revenue</h3>
            <div class="summary-number">KES <?php echo number_format($summary['total_revenue'] ?? 0, 2); ?></div>
            <div class="summary-label">All time sales</div>
        </div>
        
        <div class="summary-card">
            <h3>Total Orders</h3>
            <div class="summary-number"><?php echo number_format($summary['total_orders'] ?? 0); ?></div>
            <div class="summary-label">Completed orders</div>
        </div>
        
        <div class="summary-card">
            <h3>Average Order Value</h3>
            <div class="summary-number">KES <?php echo number_format($summary['avg_order_value'] ?? 0, 2); ?></div>
            <div class="summary-label">Per transaction</div>
        </div>
        
        <div class="summary-card">
            <h3>This Month</h3>
            <div class="summary-number">KES <?php echo number_format($current_month['monthly_total'] ?? 0, 2); ?></div>
            <div class="summary-label"><?php echo $current_month['monthly_orders'] ?? 0; ?> orders</div>
        </div>
    </div>
    
    <!-- Daily Sales Chart -->
    <?php if(!empty($daily_labels)): ?>
    <div class="chart-container">
        <div class="chart-title">Daily Sales (<?php echo date('M d, Y', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?>)</div>
        <canvas id="dailySalesChart" style="max-height: 400px;"></canvas>
    </div>
    <?php endif; ?>
    
    <!-- Monthly Sales Chart -->
    <?php if(!empty($monthly_labels)): ?>
    <div class="chart-container">
        <div class="chart-title">Monthly Sales Overview</div>
        <canvas id="monthlySalesChart" style="max-height: 400px;"></canvas>
    </div>
    <?php endif; ?>
    
    <!-- Top Selling Products -->
    <div class="chart-container">
        <div class="chart-title">🏆 Top Selling Products</div>
        <?php if($top_products && $top_products->num_rows > 0): ?>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                        <th>Performance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rank = 1;
                    $max_sold = 0;
                    $products_array = [];
                    while($product = $top_products->fetch_assoc()) {
                        $products_array[] = $product;
                        if($product['total_sold'] > $max_sold) {
                            $max_sold = $product['total_sold'];
                        }
                    }
                    
                    foreach($products_array as $product): 
                        $percentage = ($max_sold > 0) ? ($product['total_sold'] / $max_sold) * 100 : 0;
                    ?>
                        <tr>
                            <td><?php echo $rank++; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo number_format($product['total_sold']); ?></td>
                            <td class="revenue-positive">KES <?php echo number_format($product['total_revenue'], 2); ?></td>
                            <td>
                                <div style="background: #e9ecef; border-radius: 5px; overflow: hidden;">
                                    <div style="background: #28a745; width: <?php echo min(100, $percentage); ?>%; height: 20px;"></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: #999;">No sales data available yet.</p>
        <?php endif; ?>
    </div>
    
    <!-- Daily Sales Table -->
    <?php 
    // Reset daily sales query for table display
    $daily_sales_table = $conn->query("
        SELECT DATE(created_at) as date, 
               SUM(total) as daily_total, 
               COUNT(*) as order_count
        FROM orders 
        WHERE vendor_id='$vendor_id' 
          AND status='delivered'
          AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'
        GROUP BY DATE(created_at)
        ORDER BY date DESC
    ");
    ?>
    
    <?php if($daily_sales_table && $daily_sales_table->num_rows > 0): ?>
    <div class="chart-container">
        <div class="chart-title">Daily Sales Breakdown</div>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Average Order</th>
                </tr>
            </thead>
            <tbody>
                <?php while($day = $daily_sales_table->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('l, M d, Y', strtotime($day['date'])); ?></td>
                        <td><?php echo $day['order_count']; ?></td>
                        <td class="revenue-positive">KES <?php echo number_format($day['daily_total'], 2); ?></td>
                        <td>KES <?php echo number_format($day['daily_total'] / $day['order_count'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    
    <!-- Export Options -->
    <div style="display: flex; gap: 10px; justify-content: center; margin-top: 20px;">
        <a href="export_report.php?type=csv&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="download-btn" style="background: #28a745;">📊 Export as CSV</a>
    </div>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if(!empty($daily_labels) && !empty($daily_totals)): ?>
// Daily Sales Chart
new Chart(document.getElementById('dailySalesChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($daily_labels); ?>,
        datasets: [
            {
                label: 'Revenue (KES)',
                data: <?php echo json_encode($daily_totals); ?>,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.4,
                yAxisID: 'y',
            },
            {
                label: 'Orders',
                data: <?php echo json_encode($daily_counts); ?>,
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.4,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) label += ': ';
                        if (context.dataset.label === 'Revenue (KES)') {
                            label += 'KES ' + context.raw.toFixed(2);
                        } else {
                            label += context.raw;
                        }
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Revenue (KES)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Number of Orders'
                },
                grid: {
                    drawOnChartArea: false,
                },
            },
        }
    }
});
<?php endif; ?>

<?php if(!empty($monthly_labels) && !empty($monthly_totals)): ?>
// Monthly Sales Chart
new Chart(document.getElementById('monthlySalesChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($monthly_labels); ?>,
        datasets: [
            {
                label: 'Revenue (KES)',
                data: <?php echo json_encode($monthly_totals); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                yAxisID: 'y',
            },
            {
                label: 'Orders',
                data: <?php echo json_encode($monthly_counts); ?>,
                backgroundColor: 'rgba(255, 159, 64, 0.6)',
                borderColor: 'rgba(255, 159, 64, 1)',
                borderWidth: 1,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Revenue (KES)'
                }
            },
            y1: {
                position: 'right',
                title: {
                    display: true,
                    text: 'Number of Orders'
                },
                grid: {
                    drawOnChartArea: false,
                },
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) label += ': ';
                        if (context.dataset.label === 'Revenue (KES)') {
                            label += 'KES ' + context.raw.toFixed(2);
                        } else {
                            label += context.raw;
                        }
                        return label;
                    }
                }
            }
        }
    }
});
<?php endif; ?>
</script>

<?php include("../includes/footer.php"); ?>