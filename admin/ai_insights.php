<?php
include("../config/db.php");

// Initialize insights array
$insights = [];

// ==================== SALES INSIGHTS ====================
// Get total sales
$total_sales = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE status='success'")
                    ->fetch_assoc()['total'] ?? 0;
$insights[] = "💰 Total revenue generated is KES " . number_format($total_sales, 2);

// Get total orders
$total_orders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='delivered'")
                     ->fetch_assoc()['total'] ?? 0;
$insights[] = "📦 Total orders processed: " . $total_orders;

// Average order value
if($total_orders > 0) {
    $avg_order = $total_sales / $total_orders;
    $insights[] = "📊 Average order value: KES " . number_format($avg_order, 2);
}

// ==================== PRODUCT INSIGHTS ====================
// Top selling product
$top_product = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status='delivered'
    GROUP BY p.id, p.name
    ORDER BY total_sold DESC
    LIMIT 1
")->fetch_assoc();

if($top_product && $top_product['total_sold'] > 0){
    $insights[] = "🏆 Top selling product is '{$top_product['name']}' with {$top_product['total_sold']} units sold.";
} else {
    $insights[] = "🏆 No product sales data available yet.";
}

// Least selling product
$least_product = $conn->query("
    SELECT p.name, COALESCE(SUM(oi.quantity), 0) as total_sold
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN orders o ON oi.order_id = o.id AND o.status='delivered'
    GROUP BY p.id, p.name
    ORDER BY total_sold ASC
    LIMIT 1
")->fetch_assoc();

if($least_product && $least_product['total_sold'] == 0){
    $insights[] = "⚠️ '{$least_product['name']}' has not been sold yet. Consider promoting it or offering a discount.";
}

// ==================== CUSTOMER INSIGHTS ====================
// Top customer by spending
$top_customer = $conn->query("
    SELECT phone, SUM(amount) as total_spent, COUNT(*) as order_count
    FROM transactions
    WHERE status='success' AND phone IS NOT NULL AND phone != ''
    GROUP BY phone
    ORDER BY total_spent DESC
    LIMIT 1
")->fetch_assoc();

if($top_customer && $top_customer['total_spent'] > 0){
    $insights[] = "👤 Top customer (by spending): {$top_customer['phone']} spent KES " . number_format($top_customer['total_spent'], 2);
}

// Total unique customers
$unique_customers = $conn->query("
    SELECT COUNT(DISTINCT phone) as total 
    FROM transactions 
    WHERE status='success' AND phone IS NOT NULL AND phone != ''
")->fetch_assoc()['total'] ?? 0;

if($unique_customers > 0){
    $insights[] = "👥 You have served " . $unique_customers . " unique customers.";
}

// ==================== TREND INSIGHTS ====================
// Today vs yesterday sales comparison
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

if($today_sales > $yesterday_sales && $yesterday_sales > 0){
    $change = $today_sales - $yesterday_sales;
    $percent = ($change / $yesterday_sales) * 100;
    $insights[] = "📈 Sales are " . number_format($percent, 1) . "% higher than yesterday! (+KES " . number_format($change, 2) . ")";
} elseif($today_sales < $yesterday_sales && $yesterday_sales > 0) {
    $change = $yesterday_sales - $today_sales;
    $percent = ($change / $yesterday_sales) * 100;
    $insights[] = "📉 Sales are " . number_format($percent, 1) . "% lower than yesterday. (-KES " . number_format($change, 2) . ")";
} elseif($today_sales > 0 && $yesterday_sales == 0) {
    $insights[] = "📈 Great! You have sales today (KES " . number_format($today_sales, 2) . ") compared to no sales yesterday!";
} else {
    $insights[] = "📊 No sales data for today or yesterday to compare.";
}

// This week vs last week comparison
$this_week_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE YEARWEEK(created_at,1) = YEARWEEK(CURDATE(),1) AND status='success'
")->fetch_assoc()['total'] ?? 0;

$last_week_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE YEARWEEK(created_at,1) = YEARWEEK(CURDATE()-INTERVAL 7 DAY,1) AND status='success'
")->fetch_assoc()['total'] ?? 0;

if($this_week_sales > $last_week_sales && $last_week_sales > 0){
    $percent = (($this_week_sales - $last_week_sales) / $last_week_sales) * 100;
    $insights[] = "📈 This week's sales are " . number_format($percent, 1) . "% higher than last week!";
} elseif($this_week_sales < $last_week_sales && $last_week_sales > 0) {
    $percent = (($last_week_sales - $this_week_sales) / $last_week_sales) * 100;
    $insights[] = "📉 This week's sales are " . number_format($percent, 1) . "% lower than last week.";
} elseif($this_week_sales > 0 && $last_week_sales == 0) {
    $insights[] = "📈 This week has generated KES " . number_format($this_week_sales, 2) . " in sales - a great improvement from last week!";
}

// ==================== VENDOR INSIGHTS ====================
// Top performing vendor
$top_vendor = $conn->query("
    SELECT v.shop_name, SUM(o.total) as total_sales, COUNT(o.id) as order_count
    FROM vendors v
    JOIN orders o ON v.id = o.vendor_id
    WHERE o.status='delivered'
    GROUP BY v.id
    ORDER BY total_sales DESC
    LIMIT 1
")->fetch_assoc();

if($top_vendor && $top_vendor['total_sales'] > 0){
    $insights[] = "🏪 Top vendor: {$top_vendor['shop_name']} with KES " . number_format($top_vendor['total_sales'], 2) . " in sales from {$top_vendor['order_count']} orders.";
}

// Vendor count
$vendor_count = $conn->query("SELECT COUNT(*) as total FROM vendors")->fetch_assoc()['total'] ?? 0;
if($vendor_count > 0){
    $insights[] = "🏪 You have " . $vendor_count . " vendors on your platform.";
}

// ==================== STOCK INSIGHTS ====================
// Low stock products
$low_stock = $conn->query("
    SELECT COUNT(*) as total, MIN(stock) as min_stock 
    FROM products 
    WHERE stock <= 5
")->fetch_assoc();

if($low_stock && $low_stock['total'] > 0){
    $insights[] = "⚠️ " . $low_stock['total'] . " products are running low on stock (5 units or less). Restock soon!";
    
    if($low_stock['min_stock'] == 0){
        $insights[] = "🚨 Some products are completely out of stock! This may be affecting your sales.";
    }
}

// Total products
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
if($total_products > 0){
    $insights[] = "📦 You have " . $total_products . " products in your marketplace.";
}

// ==================== PENDING ORDERS INSIGHTS ====================
$pending_orders = $conn->query("
    SELECT COUNT(*) as total 
    FROM orders 
    WHERE status='pending'
")->fetch_assoc()['total'] ?? 0;

if($pending_orders > 0){
    $insights[] = "⏰ " . $pending_orders . " orders are pending processing. Process them to ensure customer satisfaction.";
} else {
    $insights[] = "✅ All orders have been processed. Great job!";
}

// ==================== MPESA PAYMENT INSIGHTS ====================
// M-Pesa transaction success rate
$total_mpesa = $conn->query("
    SELECT COUNT(*) as total 
    FROM transactions 
    WHERE status='success'
")->fetch_assoc()['total'] ?? 0;

$failed_mpesa = $conn->query("
    SELECT COUNT(*) as total 
    FROM transactions 
    WHERE status='failed'
")->fetch_assoc()['total'] ?? 0;

if($total_mpesa > 0){
    $success_rate = ($total_mpesa / ($total_mpesa + $failed_mpesa)) * 100;
    $insights[] = "💳 M-Pesa payment success rate: " . number_format($success_rate, 1) . "% (" . $total_mpesa . " successful, " . $failed_mpesa . " failed)";
}

// ==================== SEASONAL INSIGHTS ====================
$current_month = date('F');
$last_month_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE MONTH(created_at) = MONTH(CURDATE() - INTERVAL 1 MONTH)
    AND YEAR(created_at) = YEAR(CURDATE() - INTERVAL 1 MONTH)
    AND status='success'
")->fetch_assoc()['total'] ?? 0;

$current_month_sales = $conn->query("
    SELECT SUM(amount) as total 
    FROM transactions 
    WHERE MONTH(created_at) = MONTH(CURDATE())
    AND YEAR(created_at) = YEAR(CURDATE())
    AND status='success'
")->fetch_assoc()['total'] ?? 0;

if($last_month_sales > 0 && $current_month_sales > 0){
    $month_percent = (($current_month_sales - $last_month_sales) / $last_month_sales) * 100;
    if($month_percent > 0){
        $insights[] = "📅 This month's sales are " . number_format($month_percent, 1) . "% higher than last month. Great momentum!";
    } elseif($month_percent < 0){
        $insights[] = "📅 This month's sales are " . number_format(abs($month_percent), 1) . "% lower than last month. Consider running promotions.";
    }
} elseif($current_month_sales > 0 && $last_month_sales == 0) {
    $insights[] = "📅 This month you've made KES " . number_format($current_month_sales, 2) . " in sales - a great start!";
}

// ==================== RECOMMENDATIONS ====================
// Add actionable recommendations
if($total_sales == 0){
    $insights[] = "💡 Start by adding more products and promoting your marketplace to boost sales.";
} elseif($low_stock && $low_stock['total'] > 0){
    $insights[] = "💡 Restock low inventory items to prevent lost sales opportunities.";
}

if($pending_orders > 5){
    $insights[] = "💡 You have several pending orders. Processing them quickly improves customer satisfaction.";
}

if($vendor_count == 0){
    $insights[] = "💡 Recruit more vendors to increase product variety and attract more customers.";
}

if($total_products < 10){
    $insights[] = "💡 Add more products to your marketplace to provide better selection for customers.";
}

// ==================== SUMMARY ====================
// Add a summary insight
$insights[] = "📊 Overall health: " . getOverallHealth($total_sales, $pending_orders, $low_stock['total'] ?? 0, $vendor_count);

// Function to determine overall marketplace health
function getOverallHealth($sales, $pending, $low_stock, $vendors) {
    if($sales > 10000 && $pending < 5 && $low_stock < 3 && $vendors > 5) {
        return "Excellent! 🎉 Your marketplace is performing very well.";
    } elseif($sales > 5000 && $pending < 10 && $vendors > 3) {
        return "Good 👍 Keep up the momentum!";
    } elseif($sales > 1000) {
        return "Fair 📊 Room for improvement. Focus on marketing and vendor acquisition.";
    } elseif($sales > 0) {
        return "Growing 🌱 You're off to a good start! Keep adding products and vendors.";
    } else {
        return "Needs attention ⚠️ Focus on growing your product catalog and attracting customers.";
    }
}

// Remove any duplicate insights (optional)
$insights = array_unique($insights);
?>