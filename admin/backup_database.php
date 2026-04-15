<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized access");
}

// Get all tables
$tables = [];
$result = $conn->query("SHOW TABLES");
while($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

$backup = "";
foreach($tables as $table) {
    $result = $conn->query("SELECT * FROM $table");
    $num_fields = $result->field_count;
    
    $backup .= "DROP TABLE IF EXISTS $table;\n";
    $create = $conn->query("SHOW CREATE TABLE $table")->fetch_assoc();
    $backup .= $create['Create Table'] . ";\n\n";
    
    while($row = $result->fetch_assoc()) {
        $backup .= "INSERT INTO $table VALUES(";
        $values = [];
        foreach($row as $value) {
            $values[] = "'" . mysqli_real_escape_string($conn, $value) . "'";
        }
        $backup .= implode(",", $values) . ");\n";
    }
    $backup .= "\n\n";
}

// Save backup file
$filename = "backup_" . date('Y-m-d_H-i-s') . ".sql";
$filepath = "../backups/" . $filename;

if(!is_dir("../backups")) {
    mkdir("../backups", 0777, true);
}

file_put_contents($filepath, $backup);

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$filename\"");
echo $backup;
exit();
?>