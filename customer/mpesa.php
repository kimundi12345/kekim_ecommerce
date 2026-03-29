<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location='shop.php';</script>";
    exit();
}

$message = "";

if (isset($_POST['order'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    // Calculate total
    $total = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT * FROM products WHERE id='$id'");
        $p = $res->fetch_assoc();
        $total += $p['price'] * $qty;
    }

    // Create order
    $conn->query("INSERT INTO orders (customer_name, phone, total) VALUES ('$name','$phone','$total')");
    $order_id = $conn->insert_id;

    // Save order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ('$order_id','$id','$qty')");
    }

    // STK Push
    $consumerKey = "6FDnvuwGZfAVQUkeaSwQRlOQ3Qlb6FLfPV5BTmNgVme3eoFA";
    $consumerSecret = "Uv5MRMeQAVgbhsXnTLq97nSaLcztAMT9Ks9bufPn4u9Ao5xaRcuVFXHibReS073W";
    $shortCode = "174379";
    $passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

    $credentials = base64_encode($consumerKey . ":" . $consumerSecret);

    $ch = curl_init("https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = json_decode(curl_exec($ch));
    $token = $response->access_token;

    $timestamp = date("YmdHis");
    $password = base64_encode($shortCode . $passkey . $timestamp);

    $data = [
        "BusinessShortCode" => $shortCode,
        "Password" => $password,
        "Timestamp" => $timestamp,
        "TransactionType" => "CustomerPayBillOnline",
        "Amount" => $total,
        "PartyA" => $phone,
        "PartyB" => $shortCode,
        "PhoneNumber" => $phone,
       "CallBackURL" => "https://spherelike-simon-nontypically.ngrok-free.dev/kekim_ecommerce/api/mpesa/callback.php",
        "AccountReference" => "Order".$order_id,
        "TransactionDesc" => "Payment"
    ];

    $ch = curl_init("https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $stk_response = curl_exec($ch);

    // Show popup and stay on the page
    echo "<script>alert('STK Push sent. Check your phone.');</script>";

    // Optional: clear cart after order
    $_SESSION['cart'] = [];
}
?>

<h2>Checkout<link rel="stylesheet" href="../assets/css/style.css"></h2>
<form method="POST">
    <input type="text" name="name" placeholder="Your Name" required><br>
    <input type="text" name="phone" placeholder="Phone (2547XXXXXXXX)" required><br>
    <button type="submit" name="order">Place Order</button>
    <a href="/kekim_ecommerce/index.php">Home</a>
</form>