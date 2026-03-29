<?php
include("../config/db.php");

$result = $conn->query("SELECT shop_name, latitude, longitude FROM vendors");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);