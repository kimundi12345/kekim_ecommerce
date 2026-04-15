<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$hours = json_decode(file_get_contents('php://input'), true);
$hours_json = json_encode($hours);

$query = "UPDATE vendors SET business_hours = '$hours_json' WHERE id = '$vendor_id'";
$result = $conn->query($query);

echo json_encode(['success' => $result]);
?>