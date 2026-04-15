<?php
include("../config/db.php");

// Include all fields you need
$result = $conn->query("SELECT id, shop_name, latitude, longitude, phone, email FROM vendors");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>