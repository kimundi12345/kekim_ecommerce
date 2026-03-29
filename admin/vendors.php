<?php
include("../includes/header.php");
include("../config/db.php");

$result = $conn->query("SELECT * FROM vendors");
?>

<h2>Vendors<link rel="stylesheet" href="../assets/css/style.css"></h2>

<?php
while ($v = $result->fetch_assoc()) {
    echo "<div class='card'>";
    echo "<h3>".$v['shop_name']."</h3>";
    echo "<p>".$v['email']."</p>";
    echo "<a href='delete_vendor.php?id=".$v['id']."'>Delete</a>";
    echo "</div>";
}
?>

<?php include("../includes/footer.php"); ?>