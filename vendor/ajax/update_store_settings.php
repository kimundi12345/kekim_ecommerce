<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$delivery_enabled = (int)$_POST['delivery_enabled'];
$delivery_fee = (float)$_POST['delivery_fee'];
$free_delivery_min = (float)$_POST['free_delivery_min'];

$query = "UPDATE vendors SET 
          delivery_enabled = '$delivery_enabled',
          delivery_fee = '$delivery_fee',
          free_delivery_min = '$free_delivery_min'
          WHERE id = '$vendor_id'";
$result = $conn->query($query);

echo json_encode(['success' => $result]);
?>