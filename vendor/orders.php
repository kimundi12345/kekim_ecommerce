<?php
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// 🔹 Mark all orders for this vendor as seen
$conn->query("UPDATE orders SET seen=1 WHERE vendor_id='$vendor_id'");

// Handle status update
if(isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");
    echo "<script>alert('Order status updated!');</script>";
}

//Handle status update
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['update_status'])) {

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // UPDATE STATUS
    $conn->query("UPDATE orders SET status='$status' WHERE id='$order_id'");

    // GET CUSTOMER DETAILS
    $order = $conn->query("SELECT * FROM orders WHERE id='$order_id'")->fetch_assoc();

    $customer_email = $order['email']; // MAKE SURE THIS COLUMN EXISTS
    $customer_name = $order['customer_name'];

    // CREATE EMAIL MESSAGE
    if($status == "Shipped"){
        $subject = "📦 Your Order Has Been Shipped";
        $body = "
        Hello $customer_name,<br><br>
        Your order #$order_id has been <b>shipped</b> 🚚.<br>
        It is on the way to you.<br><br>
        Thank you for shopping with Kekim Sales.
        ";
    }

    if($status == "Delivered"){
        $subject = "✅ Your Order Has Been Delivered";
        $body = "
        Hello $customer_name,<br><br>
        Your order #$order_id has been <b>delivered</b> 🎉.<br>
        We hope you enjoy your purchase.<br><br>
        Thank you for shopping with Kekim Sales.
        ";
    }

    // SEND EMAIL ONLY FOR SHIPPED OR DELIVERED
    if($status == "Shipped" || $status == "Delivered"){

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jkimundi2001@gmail.com';
            $mail->Password = 'ksvdvvepwfizazsu'; // NO SPACES
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('jkimundi2001@gmail.com', 'Kekim Sales');
            $mail->addAddress($customer_email);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();

        } catch (Exception $e) {
            echo "<p style='color:red;'>Email failed: {$mail->ErrorInfo}</p>";
        }
    }

    echo "<script>alert('Order status updated!');</script>";
}


// Fetch orders for this vendor
$result = $conn->query("
    SELECT o.*, p.name AS product_name, oi.quantity
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_id = p.id
    WHERE p.vendor_id='$vendor_id'
    ORDER BY o.id DESC
");
?>

<h2>Orders for Your Products</h2>

<?php while($o = $result->fetch_assoc()): ?>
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
            <button name="update_status" style="padding:5px 10px; border-radius:5px; background:#007bff; color:white; border:none;">Update Status</button>
        </form>
    </div>
<?php endwhile; ?>