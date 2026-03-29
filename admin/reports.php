<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

//  FILTER LOGIC
$where = "WHERE status='success'";

// Default
$start_date = null;
$end_date = null;

// PRESET FILTERS
if(isset($_GET['filter'])){
    if($_GET['filter'] == 'today'){
        $where .= " AND DATE(created_at) = CURDATE()";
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
if(isset($_GET['start_date']) && isset($_GET['end_date'])){
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];

    $where .= " AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'";
}

// 📊 SUMMARY
$total_sales = $conn->query("SELECT SUM(amount) as total FROM transactions $where")
                    ->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_vendors = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'];

// 📈 SALES TREND (CURRENT + PREVIOUS)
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

while($row = $current_data->fetch_assoc()){
    $dates[] = $row['date'];
    $current_sales[] = $row['total'];

    // Previous period (7 days before)
    $prev_date = date('Y-m-d', strtotime($row['date'] . ' -7 days'));

    $prev = $conn->query("
        SELECT SUM(amount) as total
        FROM transactions
        WHERE DATE(created_at) = '$prev_date'
    ")->fetch_assoc()['total'] ?? 0;

    $previous_sales[] = $prev;
}

// 📦 PRODUCT ANALYTICS
$product_data = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY p.name
    ORDER BY total_sold DESC
    LIMIT 5
");

$product_names = [];
$product_sales = [];

while($row = $product_data->fetch_assoc()){
    $product_names[] = $row['name'];
    $product_sales[] = $row['total_sold'];
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2 style="text-align:center;"> Reports & Analytics</h2>

<!-- 📅 CUSTOM DATE RANGE -->
<form method="GET" style="text-align:center; margin:20px;">
    <input type="date" name="start_date" required>
    <input type="date" name="end_date" required>
    <button type="submit" class="btn">Apply</button>
</form>

<!-- 📅 FILTER BUTTONS -->
<div style="text-align:center; margin:20px;">
    <a href="?filter=today" class="btn">Today</a>
    <a href="?filter=week" class="btn">This Week</a>
    <a href="?filter=month" class="btn">This Month</a>
    <a href="reports.php" class="btn">All</a>
</div>

<!-- 📊 SUMMARY CARDS -->
<div style="display:flex; gap:20px; justify-content:center; flex-wrap:wrap;">

    <div class="card" style="background:#28a745; color:white;">
        <h3>Total Sales</h3>
        <p>KES <?php echo number_format($total_sales,2); ?></p>
    </div>

    <div class="card" style="background:#007bff; color:white;">
        <h3>Total Orders</h3>
        <p><?php echo $total_orders; ?></p>
    </div>

    <div class="card" style="background:#ffc107; color:white;">
        <h3>Total Products</h3>
        <p><?php echo $total_products; ?></p>
    </div>

    <div class="card" style="background:#6f42c1; color:white;">
        <h3>Total Vendors</h3>
        <p><?php echo $total_vendors; ?></p>
    </div>

</div>

<!-- 📈 SALES TREND -->
<h3 style="text-align:center; margin-top:40px;"> Sales Trend</h3>
<canvas id="salesChart"></canvas>

<!-- 📦 PRODUCT ANALYTICS -->
<h3 style="text-align:center; margin-top:40px;"> Top Selling Products</h3>
<canvas id="productChart"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// 📈 SALES COMPARISON CHART
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'Current Period',
                data: <?php echo json_encode($current_sales); ?>,
                borderColor: 'green',
                backgroundColor: 'rgba(0,128,0,0.2)',
                fill: true
            },
            {
                label: 'Previous Period',
                data: <?php echo json_encode($previous_sales); ?>,
                borderColor: 'orange',
                backgroundColor: 'rgba(255,165,0,0.2)',
                fill: true
            }
        ]
    }
});

// 📦 PRODUCT CHART
new Chart(document.getElementById('productChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($product_names); ?>,
        datasets: [{
            label: 'Units Sold',
            data: <?php echo json_encode($product_sales); ?>,
            backgroundColor: 'orange'
        }]
    }
});
</script>

<?php include("ai_insights.php"); ?>

<h3 style="text-align:center; margin-top:40px;">AI Insights</h3>

<div style="
    max-width:700px;
    margin:auto;
    background:#f8f9fa;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
">

    <?php foreach($insights as $insight): ?>
        <p style="font-size:16px; margin-bottom:10px;">
            <?php echo $insight; ?>
        </p>
    <?php endforeach; ?>

</div>

<!-- 📄 PDF -->
<div style="text-align:center; margin-top:20px;">
    <a href="report_pdf.php" target="_blank" style="
        background:#dc3545;
        color:white;
        padding:10px 20px;
        border-radius:5px;
        text-decoration:none;
    ">
        📄 Download PDF Report
    </a>
</div>

<?php include("../includes/footer.php"); ?>