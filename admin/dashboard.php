<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Admin Dashboard</h2>

<div style="text-align:center;">
    <a href="vendors.php">Manage Vendors</a>
    <a href="products.php">Manage Products</a>
    <a href="orders.php">Manage Orders</a>
    <a href="transactions.php">Transactions</a>
    <a href="reports.php">view reports</a>
    <a href="messages.php">Messages</a>
     <a href="register_admin.php">register new admin</a>
      <a href="/kekim_ecommerce/vendor/register.php">register new vendor</a>
        <a href="logout.php">**END SESSION**</a>
</div>

<?php
;

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Get stats
$vendors_count = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'];
$products_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders_count = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$transactions_count = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
?>



<div style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px; margin-top:20px;">

    <div class="card" style="flex:1 1 200px; text-align:center; background:#007bff; color:white;">
        <h3>Total Vendors</h3>
        <p style="font-size:24px;"><?php echo $vendors_count; ?></p>
        <a href="vendors.php" style="background:white; color:#007bff;">Manage Vendors</a>
    </div>

    <div class="card" style="flex:1 1 200px; text-align:center; background:#28a745; color:white;">
        <h3>Total Products</h3>
        <p style="font-size:24px;"><?php echo $products_count; ?></p>
        <a href="products.php" style="background:white; color:#28a745;">Manage Products</a>
    </div>

    <div class="card" style="flex:1 1 200px; text-align:center; background:#ffc107; color:white;">
        <h3>Total Orders</h3>
        <p style="font-size:24px;"><?php echo $orders_count; ?></p>
        <a href="orders.php" style="background:white; color:#ffc107;">Manage Orders</a>
    </div>

    <div class="card" style="flex:1 1 200px; text-align:center; background:#dc3545; color:white;">
        <h3>Total Transactions</h3>
        <p style="font-size:24px;"><?php echo $transactions_count; ?></p>
        <a href="transactions.php" style="background:white; color:#dc3545;">View Transactions</a>
    </div>
   

</div>

<?php include("../includes/footer.php"); ?>