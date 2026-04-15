<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$type = isset($_GET['type']) ? $_GET['type'] : 'csv';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d', strtotime('-30 days'));
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Get sales data
$sales_data = $conn->query("
    SELECT DATE(created_at) as date, 
           SUM(total) as daily_total, 
           COUNT(*) as order_count
    FROM orders 
    WHERE vendor_id='$vendor_id' 
      AND status='delivered'
      AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'
    GROUP BY DATE(created_at)
    ORDER BY date DESC
");

if ($type == 'csv') {
    // Export as CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date', 'Orders', 'Revenue (KES)', 'Average Order (KES)']);
    
    while($row = $sales_data->fetch_assoc()) {
        fputcsv($output, [
            $row['date'],
            $row['order_count'],
            number_format($row['daily_total'], 2),
            number_format($row['daily_total'] / $row['order_count'], 2)
        ]);
    }
    
    fclose($output);
    exit();
} else {
    // For PDF, you'll need to install TCPDF or DOMPDF
    // For now, redirect back
    header("Location: sales_report.php?start_date=$start_date&end_date=$end_date");
    exit();
}
?>