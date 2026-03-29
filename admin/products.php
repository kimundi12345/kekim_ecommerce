<?php
include("../includes/header.php");
include("../config/db.php");

$result = $conn->query("SELECT * FROM products");
?>

<h2>Products <link rel="stylesheet" href="../assets/css/style.css"></h2>

<?php
while ($p = $result->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<h3>".$p['name']."</h3>";
    echo "<p>KES ".$p['price']."</p>";
    echo "<a href='delete_product.php?id=".$p['id']."'>Delete</a>";
    echo "</div>";
}
?>

<?php include("../includes/footer.php"); ?>