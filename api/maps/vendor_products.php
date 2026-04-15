<?php
include("../../config/db.php");

header("Content-Type: application/json");

if(!isset($_GET['vendor_id'])){
    echo json_encode([]);
    exit();
}

$vendor_id = mysqli_real_escape_string($conn, $_GET['vendor_id']);

$result = $conn->query("
    SELECT id, name, price, image
    FROM products
    WHERE vendor_id = '$vendor_id'
    LIMIT 5
");

$products = [];

while($row = $result->fetch_assoc()){
    // Make sure image path is correct for frontend
    if($row['image']) {
        $row['image'] = "../uploads/products/" . $row['image'];
    }
    $products[] = $row;
}

echo json_encode($products);
?>