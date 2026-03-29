<?php
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

// Vendor ID
$vendor_id = $_SESSION['vendor_id'];

// New Orders (unseen)
$new_orders = $conn->query("
    SELECT * FROM orders 
    WHERE vendor_id='$vendor_id' AND seen=0
");

// Product count
$products_count = $conn->query("SELECT COUNT(*) as total FROM products WHERE vendor_id='$vendor_id'")->fetch_assoc()['total'];

// Sales per product for this vendor
$sales_data = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.vendor_id = '$vendor_id'
    GROUP BY p.name
")->fetch_all(MYSQLI_ASSOC);

$labels = [];
$data = [];
foreach($sales_data as $row){
    $labels[] = $row['name'];
    $data[] = $row['total_sold'];
}
?>

<h2>Vendor Dashboard</h2>

<!-- 🔔 New Orders Notifications -->
<h3>🔔 New Orders</h3>
<?php if($new_orders->num_rows > 0): ?>
    <div style="background:#fff3cd; padding:10px; border-radius:8px; margin-bottom:20px;">
        <?php while($order = $new_orders->fetch_assoc()): ?>
            <p>
                🆕 Order #<?php echo $order['id']; ?> - 
                KES <?php echo $order['total']; ?> 
                <a href="view_orders.php" style="margin-left:10px;">View</a>
            </p>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>No new orders</p>
<?php endif; ?>

<!-- 🟢 Dashboard Cards -->
<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; margin-top:20px;">

    <div class="card" style="flex:1 1 200px; text-align:center; background:#28a745; color:white;">
        <h3>My Products</h3>
        <p style="font-size:24px;"><?php echo $products_count; ?></p>
        <a href="my_products.php" style="background:white; color:#28a745;">Manage Products</a>
    </div>

    <div class="card" style="flex:1 1 200px; text-align:center; background:#ffc107; color:white;">
        <h3>Orders</h3>
        <?php 
        $orders_count = $conn->query("SELECT COUNT(*) as total FROM orders WHERE vendor_id='$vendor_id'")->fetch_assoc()['total'];
        ?>
        <p style="font-size:24px;"><?php echo $orders_count; ?></p>
        <a href="orders.php" style="background:white; color:#ffc107;">View Orders</a>
    </div>

    <div class="card" style="flex:1 1 200px; text-align:center; background:#007bff; color:white;">
        <h3>Add Product</h3>
        <p>Add new items to your store</p>
        <a href="add_product.php" style="background:white; color:#007bff;">Add Product</a>
    </div>

</div>

<!-- 📊 Sales per Product Chart -->
<h3 style="margin-top:40px; text-align:center;">Sales per Product</h3>
<canvas id="salesChart" width="600" height="300"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(ctx, {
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
    options: { scales: { y: { beginAtZero: true } } }
});
</script>

<?php include("../includes/footer.php"); ?>