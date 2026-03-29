<?php
include("../includes/header.php");
include("../config/db.php");

$result = $conn->query("SELECT * FROM orders");
?>

<h2>Orders <link rel="stylesheet" href="../assets/css/style.css"></h2>

<?php
while ($o = $result->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<p>Order ID: ".$o['id']."</p>";
    echo "<p>Customer: ".$o['customer_name']."</p>";
    echo "<p>Total: KES ".$o['total']."</p>";
    echo "<p>Status: ".$o['status']."</p>";
    echo "</div>";
}
?>

<?php include("../includes/footer.php"); ?>