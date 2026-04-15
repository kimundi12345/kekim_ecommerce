<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

// Clear temporary files
$cache_dir = "../cache";
if(is_dir($cache_dir)) {
    $files = glob($cache_dir . "/*");
    foreach($files as $file) {
        if(is_file($file)) {
            unlink($file);
        }
    }
}

// Clear any session cache if needed
// $_SESSION = [];

echo json_encode(['success' => true]);
?>