<?php
include("includes/header.php");
?>

<link rel="stylesheet" href="assets/css/style.css">

<h2 style="text-align:center;">Kekim Sales User Manual</h2>

<div style="max-width:900px; margin:auto; padding:20px; background:#f8f9fa; border-radius:10px;">

    <h3>1. <b>Customer Guide</b></h3>
    <ul>
        <li>Browse products on the <strong>Home</strong> page.</li>
        <li>Click <strong>Add to Cart</strong> to select items.</li>
        <li>Open the <strong>Cart</strong> to review your items.</li>
        <li>Click <strong>Checkout</strong> and enter your name and phone number.</li>
        <li>Complete payment via <strong>M-Pesa STK Push</strong>.</li>
        <li>You will receive a prompt on your phone to confirm payment.</li>
    </ul>

    <h3>2.<b> Payment Process (M-Pesa)</b></h3>
    <ul>
        <li>After checkout, the system sends an <strong>STK Push</strong> to your phone.</li>
        <li>Enter your M-Pesa PIN to complete the transaction.</li>
        <li>Payment is recorded automatically in the system.</li>
    </ul>

    <h3>3. <b> Order Tracking</b></h3>
    <ul>
        <li>Vendors receive new order notifications.</li>
        <li>Order status changes: <strong>Pending → Shipped → Delivered</strong>.</li>
        <li>You may receive SMS or email updates when your order is delivered.</li>
    </ul>

    <h3>4. <b> Vendor Guide</b></h3>
    <ul>
        <li>Login via <strong>Vendor Login</strong>.</li>
        <li>Access your <strong>Dashboard</strong>.</li>
        <li>Add, edit, or delete products.</li>
        <li>View and manage customer orders.</li>
        <li>Update order status (Pending, Shipped, Delivered).</li>
        <li>Receive notifications for new orders.</li>
    </ul>

    <h3>5. <b>Vendor Discovery (Map Feature)</b></h3>
    <ul>
        <li>Customers can find vendors using the <strong>Find Vendors</strong> map.</li>
        <li>The system shows nearby vendors based on location.</li>
        <li>Delivery distance is calculated automatically.</li>
    </ul>

    <h3>6. <b>Delivery Fee Calculation </b></h3>
    <ul>
        <li>Delivery fee is calculated as:</li>
        <li><strong>Distance × Rate per KM</strong></li>
    </ul>

    <h3>7. <b>Admin Dashboard </b></h3>
    <ul>
        <li>View total sales, orders, vendors, and products.</li>
        <li>Analyze sales trends using charts.</li>
        <li>Filter reports by date (today, week, month, custom).</li>
        <li>Download reports as PDF.</li>
        <li>View and reply to customer messages.</li>
    </ul>

    <h3>8. <b> AI Recommendations</b></h3>
    <ul>
        <li>The system suggests products based on customer behavior.</li>
        <li>Helps customers discover relevant items easily.</li>
    </ul>

    <h3>9. <b>Communication System</b></h3>
    <ul>
        <li>Customers can send messages via the <strong>Contact</strong> page.</li>
        <li>Admin can reply via email.</li>
        <li>WhatsApp notifications can be sent to admin.</li>
    </ul>

    <h3>10. <b> Security Features</b></h3>
    <ul>
        <li>Secure login system for vendors and admin.</li>
        <li>Safe payment via M-Pesa API.</li>
        <li>Data stored securely in database.</li>
    </ul>

</div>

<?php include("includes/footer.php"); ?>