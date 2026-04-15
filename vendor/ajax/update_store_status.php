<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$status = mysqli_real_escape_string($conn, $_POST['status']);

$query = "UPDATE vendors SET status = '$status' WHERE id = '$vendor_id'";
$result = $conn->query($query);

echo json_encode(['success' => $result]);
?>