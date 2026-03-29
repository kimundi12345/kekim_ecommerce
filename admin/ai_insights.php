<?php
include("../config/db.php");

// Get key data
$total_sales = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE status='success'")
                    ->fetch_assoc()['total'] ?? 0;

$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders")
                     ->fetch_assoc()['total'];

$top_product = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY p.name
    ORDER BY total_sold DESC
    LIMIT 1
")->fetch_assoc();

$top_customer = $conn->query("
    SELECT phone, SUM(amount) as total_spent
    FROM transactions
    WHERE status='success'
    GROUP BY phone
    ORDER BY total_spent DESC
    LIMIT 1
")->fetch_assoc();

//  Generate insights
$insights = [];

$insights[] = "💰 Total revenue generated is KES " . number_format($total_sales,2);
$insights[] = "📦 Total orders processed: " . $total_orders;

if($top_product){
    $insights[] = "🏆 Top selling product is '{$top_product['name']}' with {$top_product['total_sold']} units sold.";
}

if($top_customer){
    $insights[] = "👤 Top customer (by spending): {$top_customer['phone']}";
}

// Simple trend insight
$today_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE DATE(created_at)=CURDATE() AND status='success'
")->fetch_assoc()['total'] ?? 0;

$yesterday_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE DATE(created_at)=CURDATE()-INTERVAL 1 DAY AND status='success'
")->fetch_assoc()['total'] ?? 0;

if($today_sales > $yesterday_sales){
    $insights[] = "📈 Sales are increasing compared to yesterday.";
} else {
    $insights[] = "📉 Sales are lower than yesterday.";
}

?>