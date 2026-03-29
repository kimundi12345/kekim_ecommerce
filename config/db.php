<?php
$conn = new mysqli("localhost", "root", "", "kekim_ecommerce");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>