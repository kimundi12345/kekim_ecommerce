<?php
session_start();
include("../config/db.php");
// After your cart display code
include("ai_recommendations.php");



if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Add to cart
// Add to cart
if (isset($_GET['add'])) {

    $id = $_GET['add'];

    // Get product stock
    $product = $conn->query("SELECT stock FROM products WHERE id='$id'")->fetch_assoc();

    $current_qty = $_SESSION['cart'][$id] ?? 0;

    // ✅ Check stock before adding
    if($current_qty < $product['stock']){
        $_SESSION['cart'][$id] = $current_qty + 1;
    } else {
        echo "<script>alert('Stock limit reached!'); window.location='cart.php';</script>";
        exit();
    }

    header("Location: cart.php");
    exit();

    // Remove item

}
?>
<?php

if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}?>

<!-- 🛒 HEADER -->
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#007bff;
    color:white;
    padding:15px 20px;
    border-radius:8px;
">
    <h2>Your Cart</h2>

    <div style="position:relative;">
        🛒
        <span style="
            position:absolute;
            top:-10px;
            right:-15px;
            background:red;
            color:white;
            border-radius:50%;
            padding:5px 8px;
            font-size:12px;
        ">
            <?php echo $cart_count; ?>
        </span>
    </div>
</div>

<?php $total = 0; ?>

<!-- 🧾 CART ITEMS -->
<div style="margin-top:20px;">

<?php if (empty($_SESSION['cart'])): ?>

    <p style="color:red; font-weight:bold;">Your cart is empty</p>

<?php else: ?>

    <?php foreach ($_SESSION['cart'] as $id => $qty): 
        $result = $conn->query("SELECT * FROM products WHERE id='$id'");
        $product = $result->fetch_assoc();

        $subtotal = $product['price'] * $qty;
        $total += $subtotal;
    ?>

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        background:#f8f9fa;
        padding:15px;
        margin-bottom:10px;
        border-radius:8px;
        box-shadow:0 2px 5px rgba(0,0,0,0.1);
    ">

        <div>
            <strong><?php echo $product['name']; ?></strong><br>
            <small>KES <?php echo $product['price']; ?></small>
        </div>

        <div>
            Qty: <strong><?php echo $qty; ?></strong>
        </div>

        <div>
            <strong>KES <?php echo $subtotal; ?></strong>
        </div>

        <div>
            <a href="?remove=<?php echo $id; ?>" style="
                color:white;
                background:red;
                padding:5px 10px;
                border-radius:5px;
                text-decoration:none;
            ">
                Remove
            </a>
        </div>

    </div>

    <?php endforeach; ?>

<?php endif; ?>

</div>

<!-- 💰 TOTAL + ACTIONS -->
<?php if (!empty($_SESSION['cart'])): ?>
<div style="
    margin-top:20px;
    padding:15px;
    background:#e9ecef;
    border-radius:8px;
    text-align:right;
">
    <h3>Total: KES <?php echo $total; ?></h3>
</div>

<div style="
    display:flex;
    justify-content:space-between;
    margin-top:20px;
">

    <!-- Continue Shopping -->
    <a href="shop.php" style="
        background:#6c757d;
        color:white;
        padding:10px 20px;
        text-decoration:none;
        border-radius:5px;
        font-weight:bold;
    ">
        ⬅ Continue Shopping
    </a>

    <!-- Checkout -->
    <a href="checkout.php" style="
        background:#28a745;
        color:white;
        padding:10px 20px;
        text-decoration:none;
        border-radius:5px;
        font-weight:bold;
    ">
        Proceed to Checkout ➡
    </a>
    

</div>
<?php endif; ?>