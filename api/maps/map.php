<?php
include("../../config/db.php");

// Set JSON header
header("Content-Type: application/json");

// Fetch vendors with location
$result = $conn->query("
    SELECT id, shop_name, latitude, longitude
    FROM vendors
    WHERE latitude IS NOT NULL AND longitude IS NOT NULL
");

$vendors = [];

while ($row = $result->fetch_assoc()) {
    $vendors[] = [
        "id" => $row['id'],
        "shop_name" => $row['shop_name'],
        "latitude" => (float)$row['latitude'],
        "longitude" => (float)$row['longitude']
    ];
}

// Return JSON
echo json_encode($vendors);