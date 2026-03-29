<?php
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Mark all orders as seen for this vendor
$conn->query("UPDATE orders SET seen=1 WHERE vendor_id='$vendor_id'");

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");
    echo "<script>alert('Order status updated!');</script>";

    // Optional: send SMS or email if delivered
    if ($status === "Delivered") {
        $order = $conn->query("SELECT customer_name, phone FROM orders WHERE id='$order_id'")->fetch_assoc();
        $message = "Hello {$order['customer_name']}, your order #$order_id has been delivered. Thank you for shopping with us!";
        // For SMS: integrate with an SMS API like Africa's Talking or Twilio
        // For email: use PHP mail() or PHPMailer
    }
}

// Fetch all orders for vendor products
$orders = $conn->query("
    SELECT o.*, p.name AS product_name, oi.quantity
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE p.vendor_id='$vendor_id'
    ORDER BY o.id DESC
");
?>

<h2>All Orders for Your Products</h2>

<?php if ($orders->num_rows == 0): ?>
    <p>No orders yet.</p>
<?php else: ?>
    <?php while ($o = $orders->fetch_assoc()): ?>
        <div class="card" style="padding:15px; margin-bottom:15px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <p><strong>Order ID:</strong> <?php echo $o['id']; ?></p>
            <p><strong>Customer:</strong> <?php echo $o['customer_name']; ?></p>
            <p><strong>Product:</strong> <?php echo $o['product_name']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $o['quantity']; ?></p>
            <p><strong>Total:</strong> KES <?php echo $o['total']; ?></p>
            <p><strong>Status:</strong> <?php echo $o['status']; ?></p>

            <form method="POST" style="text-align:center; margin-top:10px;">
                <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                <select name="status" style="padding:5px; border-radius:5px;">
                    <option value="Pending" <?php if($o['status']=='Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Shipped" <?php if($o['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                    <option value="Delivered" <?php if($o['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                </select>
                <button name="update_status" style="padding:5px 10px; border-radius:5px; background:#007bff; color:white; border:none; margin-left:5px;">Update Status</button>
            </form>
        </div>
    <?php endwhile; ?>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>