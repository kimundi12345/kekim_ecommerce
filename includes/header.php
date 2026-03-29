<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Cart count
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kekim Sales</title>
    <link rel="stylesheet" href="/kekim_ecommerce/assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div style="background:#333; padding:15px;">
    <div style="width:90%; margin:auto; display:flex; justify-content:space-between; align-items:center;">
        
        <h2 style="color:white;">Kekim Sales</h2>

        <div style="display:flex; align-items:center; gap:15px;">

            <a href="/kekim_ecommerce/index.php">Home</a>
            <a href="/kekim_ecommerce/customer/map.php">Find Vendors</a>

            <?php if(isset($_SESSION['vendor_id'])): ?>
                <a href="/kekim_ecommerce/vendor/dashboard.php">Dashboard</a>
                <a href="/kekim_ecommerce/vendor/logout.php">**END SESSION**</a>
            <?php else: ?>
                <a href="/kekim_ecommerce/vendor/login.php">Vendor Login</a>
                <a href="/kekim_ecommerce/admin/login.php">Admin Panel</a>
            <?php endif; ?>

            <!-- 🛒 CART WITH COUNT -->
            <a href="/kekim_ecommerce/customer/cart.php" style="
                position:relative;
                color:white;
                text-decoration:none;
                font-weight:bold;
            ">
                🛒 Cart

                <?php if($cart_count > 0): ?>
                <span style="
                    position:absolute;
                    top:-8px;
                    right:-12px;
                    background:red;
                    color:white;
                    border-radius:50%;
                    padding:3px 7px;
                    font-size:12px;
                ">
                    <?php echo $cart_count; ?>
                </span>
                <?php endif; ?>
            </a>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- BACK BUTTON -->
<div style="margin-bottom:15px; width:90%; margin:auto;">
    <button onclick="goBack()" style="
        padding:8px 12px;
        background:#6c757d;
        color:white;
        border:none;
        border-radius:5px;
        cursor:pointer;
    ">
        ⬅ Back
    </button>
</div>

<script>
function goBack() {
    window.history.back();
}
</script>

<div class="container">