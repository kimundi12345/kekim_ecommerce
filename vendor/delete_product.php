<?php
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Check if product ID is provided
if (!isset($_GET['id'])) {
    echo "<p style='color:red;'>No product specified.</p>";
    exit();
}

$product_id = intval($_GET['id']);

// Verify that the product belongs to this vendor
$res = $conn->query("SELECT * FROM products WHERE id='$product_id' AND vendor_id='$vendor_id'");
if ($res->num_rows === 0) {
    echo "<p style='color:red;'>Product not found or you do not have permission to delete it.</p>";
    exit();
}

// Delete product
$conn->query("DELETE FROM products WHERE id='$product_id'");

// Optional: Delete the image file
$product = $res->fetch_assoc();
$image_path = "../assets/images/".$product['image'];
if (file_exists($image_path)) {
    unlink($image_path);
}

// Redirect back to vendor products page
header("Location: my_products.php?msg=deleted");
exit();
?>