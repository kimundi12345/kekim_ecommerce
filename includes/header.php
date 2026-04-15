<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kekim Sales</title>
    <link rel="stylesheet" href="/kekim_ecommerce/assets/css/style.css">

    <style>
    /* 🌊 GLASS NAVBAR */
    .navbar {
        position: sticky;
        top: 0;
        z-index: 1000;

        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        padding: 15px 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .nav-container {
        width: 90%;
        margin: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        color: white;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .nav-links a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        position: relative;
        transition: 0.3s;
    }

    /* ✨ Hover underline animation */
    .nav-links a::after {
        content: "";
        position: absolute;
        width: 0%;
        height: 2px;
        background: #00f2fe;
        left: 0;
        bottom: -4px;
        transition: 0.3s;
    }

    .nav-links a:hover::after {
        width: 100%;
    }

    /* 🛒 CART BADGE */
    .cart {
        position: relative;
        font-weight: bold;
    }

    .cart-badge {
        position: absolute;
        top: -8px;
        right: -12px;
        background: red;
        color: white;
        border-radius: 50%;
        padding: 3px 7px;
        font-size: 12px;
    }

    /* 🔘 BACK BUTTON */
    .back-btn {
        margin: 15px auto;
        width: 90%;
    }

    .back-btn button {
        padding: 8px 14px;
        background: rgba(0,0,0,0.6);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }

    .back-btn button:hover {
        background: #007bff;
    }
    </style>
</head>
<body>

<!-- 🌊 NAVBAR -->
<div class="navbar">
    <div class="nav-container">

        <div class="logo">🌊 Kekim Sales</div>

        <div class="nav-links">

            <a href="/kekim_ecommerce/index.php">Home</a>
            <a href="/kekim_ecommerce/customer/map.php">Find Vendors</a>

            <?php if(isset($_SESSION['vendor_id'])): ?>
                <a href="/kekim_ecommerce/vendor/dashboard.php">Dashboard</a>
                <a href="/kekim_ecommerce/vendor/logout.php">Logout</a>
            <?php else: ?>
                <a href="/kekim_ecommerce/vendor/login.php">Vendor</a>
                <a href="/kekim_ecommerce/admin/login.php">Admin</a>
            <?php endif; ?>

            <!-- 🛒 CART -->
            <a href="/kekim_ecommerce/customer/cart.php" class="cart">
                🛒
                <?php if($cart_count > 0): ?>
                    <span class="cart-badge"><?php echo $cart_count; ?></span>
                <?php endif; ?>
            </a>

        </div>
    </div>
</div>

<!-- 🔙 BACK BUTTON -->
<div class="back-btn">
    <button onclick="goBack()">⬅ Back</button>
</div>

<script>
function goBack() {
    window.history.back();
}
</script>

<div class="container">