<?php
include("../includes/header.php");
include("../config/db.php");

$result = $conn->query("SELECT * FROM transactions ORDER BY id DESC");
?>

<link rel="stylesheet" href="../assets/css/style.css">

<h2 style="text-align:center; margin-bottom:20px;">💳 Transactions</h2>

<?php if($result->num_rows > 0): ?>

<table style="
    width:95%;
    margin:auto;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
">
    <tr style="background:#007bff; color:white;">
        <th style="padding:10px;">#</th>
        <th>Order ID</th>
        <th>M-Pesa Code</th>
        <th>Amount (KES)</th>
        <th>Phone</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    <?php while ($t = $result->fetch_assoc()): ?>
    <tr style="text-align:center; border-bottom:1px solid #ddd;">
        <td style="padding:10px;"><?php echo $t['id']; ?></td>
        <td><?php echo $t['order_id']; ?></td>
        <td style="color:green; font-weight:bold;"><?php echo $t['mpesa_code']; ?></td>
        <td>KES <?php echo number_format($t['amount'], 2); ?></td>
        <td><?php echo $t['phone']; ?></td>
        <td>
            <?php if($t['status'] == 'success'): ?>
                <span style="color:green; font-weight:bold;">✔ Success</span>
            <?php else: ?>
                <span style="color:red; font-weight:bold;">✖ Failed</span>
            <?php endif; ?>
        </td>
        <td><?php echo $t['created_at']; ?></td>
    </tr>
    <?php endwhile; ?>

</table>

<?php else: ?>

<p style="text-align:center; color:red; font-weight:bold;">
    No transactions found.
</p>

<?php endif; ?>

<?php include("../includes/footer.php"); ?>