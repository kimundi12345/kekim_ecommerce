<?php
session_start();
include("../config/db.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2>Checkout</h2>

<!-- 🧾 FORM -->
<form method="POST" style="
    max-width:400px;
    margin-top:15px;
">

    <input type="text" name="name" placeholder="Your Name" required style="
        width:100%;
        padding:10px;
        margin-bottom:10px;
        border-radius:5px;
        border:1px solid #ccc;
    ">

    <input type="text" name="phone" placeholder="Phone (2547XXXXXXXX)" required style="
        width:100%;
        padding:10px;
        margin-bottom:10px;
        border-radius:5px;
        border:1px solid #ccc;
    ">

    <button type="submit" name="order" style="
        width:100%;
        background:#28a745;
        color:white;
        padding:10px;
        border:none;
        border-radius:5px;
        font-weight:bold;
    ">
        Place Order
    </button>
    <a href="/kekim_ecommerce/index.php">Home</a>

</form>

<!-- 🔁 CONTINUE SHOPPING BUTTON -->
<div style="margin-top:15px;">
    <a href="shop.php" style="
        background:#6c757d;
        color:white;
        padding:10px 20px;
        text-decoration:none;
        border-radius:5px;
        font-weight:bold;
        display:inline-block;
    ">
        ⬅ Continue Shopping
    </a>
</div>

<?php
if (isset($_POST['order'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $total = 0;

    foreach ($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT * FROM products WHERE id='$id'");
        $p = $res->fetch_assoc();
        $total += $p['price'] * $qty;
    }

    // 🔹 Get vendor from first product
    $first_product_id = array_key_first($_SESSION['cart']);
    $res = $conn->query("SELECT vendor_id FROM products WHERE id='$first_product_id'");
    $vendor = $res->fetch_assoc();
    $vendor_id = $vendor['vendor_id'];

    // 🔹 Insert order with vendor_id
    $conn->query("INSERT INTO orders (customer_name, phone, total, vendor_id) 
                  VALUES ('$name','$phone','$total','$vendor_id')");

    $order_id = $conn->insert_id;

    // Save order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity)
                      VALUES ('$order_id','$id','$qty')");
    }

    $_SESSION['order_id'] = $order_id;

    header("Location: mpesa.php");
    exit();
}
?>