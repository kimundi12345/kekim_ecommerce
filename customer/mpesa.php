<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location='shop.php';</script>";
    exit();
}

$message = "";
$error = "";

if (isset($_POST['order'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Validate inputs
    if (empty($name)) {
        $error = "Please enter your name.";
    } elseif (empty($phone)) {
        $error = "Please enter your phone number.";
    } elseif (empty($email)) {
        $error = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Calculate total
        $total = 0;
        $cart_valid = true;
        foreach ($_SESSION['cart'] as $id => $qty) {
            $res = $conn->query("SELECT price, stock FROM products WHERE id='$id'");
            $p = $res->fetch_assoc();
            if (!$p) {
                $error = "Product not found.";
                $cart_valid = false;
                break;
            }
            if ($p['stock'] < $qty) {
                $error = "Insufficient stock for one or more items.";
                $cart_valid = false;
                break;
            }
            $total += $p['price'] * $qty;
        }
        
        if ($cart_valid && empty($error)) {
            // Get vendor from first product
            $first_product_id = array_key_first($_SESSION['cart']);
            $res = $conn->query("SELECT vendor_id FROM products WHERE id='$first_product_id'");
            $vendor = $res->fetch_assoc();
            $vendor_id = $vendor['vendor_id'];

            // INSERT ORDER
            $conn->query("INSERT INTO orders (customer_name, phone, email, total, vendor_id, status, created_at) 
                          VALUES ('$name','$phone','$email','$total','$vendor_id', 'pending', NOW())");

            $order_id = $conn->insert_id;

            // Save order items and reduce stock
            foreach ($_SESSION['cart'] as $id => $qty) {
                $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price)
                              SELECT '$order_id', '$id', '$qty', price FROM products WHERE id='$id'");
                
                // Reduce stock
                $conn->query("UPDATE products SET stock = stock - $qty WHERE id='$id'");
            }

            $_SESSION['order_id'] = $order_id;
            $_SESSION['order_total'] = $total;
            $_SESSION['customer_phone'] = $phone;
            $_SESSION['customer_email'] = $email;
            $_SESSION['customer_name'] = $name;

            // STK Push
            $consumerKey = "6FDnvuwGZfAVQUkeaSwQRlOQ3Qlb6FLfPV5BTmNgVme3eoFA";
            $consumerSecret = "Uv5MRMeQAVgbhsXnTLq97nSaLcztAMT9Ks9bufPn4u9Ao5xaRcuVFXHibReS073W";
            $shortCode = "174379";
            $passkey = "bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919";

            // Get access token
            $credentials = base64_encode($consumerKey . ":" . $consumerSecret);
            $ch = curl_init("https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials");
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = json_decode(curl_exec($ch));
            
            if (!isset($response->access_token)) {
                $error = "Failed to initiate M-Pesa payment. Please try again.";
            } else {
                $token = $response->access_token;
                $timestamp = date("YmdHis");
                $password = base64_encode($shortCode . $passkey . $timestamp);

                $data = [
                    "BusinessShortCode" => $shortCode,
                    "Password" => $password,
                    "Timestamp" => $timestamp,
                    "TransactionType" => "CustomerPayBillOnline",
                    "Amount" => round($total),
                    "PartyA" => $phone,
                    "PartyB" => $shortCode,
                    "PhoneNumber" => $phone,
                    "CallBackURL" => "https://spherelike-simon-nontypically.ngrok-free.dev/kekim_ecommerce/api/mpesa/callback.php",
                    "AccountReference" => "Order" . $order_id,
                    "TransactionDesc" => "Payment for Order #" . $order_id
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
                $stk_result = json_decode($stk_response);

                if (isset($stk_result->ResponseCode) && $stk_result->ResponseCode == "0") {
                    $message = "STK Push sent successfully! Please check your phone and enter your PIN to complete payment.";
                    // Clear cart only after successful STK push initiation
                    // $_SESSION['cart'] = []; // Uncomment if you want to clear cart
                } else {
                    $error = "STK Push failed: " . ($stk_result->errorMessage ?? "Unknown error");
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Kekim E-commerce</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .checkout-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .checkout-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        
        .checkout-container h2::before {
            content: "🛒 ";
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.3);
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
        }
        
        .btn-home {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-home:hover {
            background: #5a6268;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .order-summary h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .order-summary table {
            width: 100%;
        }
        
        .order-summary td {
            padding: 5px 0;
        }
        
        .order-total {
            font-weight: bold;
            font-size: 18px;
            color: #28a745;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 5px;
        }
        
        .info-text {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Checkout</h2>
    
    <?php if($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <!-- Order Summary -->
    <div class="order-summary">
        <h3>Order Summary</h3>
        <table>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty):
                $res = $conn->query("SELECT name, price FROM products WHERE id='$id'");
                $p = $res->fetch_assoc();
                $subtotal = $p['price'] * $qty;
                $total += $subtotal;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($p['name']); ?> x <?php echo $qty; ?></td>
                <td align="right">KES <?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="order-total">
                <td><strong>Total:</strong></td>
                <td align="right"><strong>KES <?php echo number_format($total, 2); ?></strong></td>
            </tr>
        </table>
    </div>
    
    <form method="POST">
        <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
        </div>
        
        <div class="form-group">
            <label>Phone Number *</label>
            <input type="tel" name="phone" class="form-control" placeholder="2547XXXXXXXX" required>
            <div class="info-text">Enter your M-Pesa registered phone number</div>
        </div>
        
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
            <div class="info-text">Order confirmation will be sent to this email</div>
        </div>
        
        <button type="submit" name="order" class="btn">Place Order & Pay</button>
        <a href="cart.php" class="btn-home">← Back to Cart</a>
        <a href="shop.php" class="btn-home" style="margin-top: 5px;">Continue Shopping</a>
    </form>
</div>

<?php include("../includes/footer.php"); ?>