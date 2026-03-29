<?php
include("../config/db.php");

// Assume $customer_id is optional if you track logins
// For now, we recommend based on products in the cart


$cart_items = $_SESSION['cart'] ?? [];

$recommendations = [];

if (!empty($cart_items)) {
    // Get categories of products in cart
    $ids = implode(",", array_keys($cart_items));
    $categories = $conn->query("SELECT DISTINCT category FROM products WHERE id IN ($ids)");
    
    $cat_array = [];
    while ($row = $categories->fetch_assoc()) {
        $cat_array[] = "'".$row['category']."'";
    }
    
    if (!empty($cat_array)) {
        $cat_list = implode(",", $cat_array);

        // Recommend other products in same category, not in cart
        $res = $conn->query("
            SELECT * FROM products 
            WHERE category IN ($cat_list) AND id NOT IN ($ids) 
            LIMIT 5
        ");
        
        while($p = $res->fetch_assoc()) {
            $recommendations[] = $p;
        }
    }
} else {
    // If cart is empty, show top 5 popular products (by sold quantity)
    $res = $conn->query("
        SELECT p.*, SUM(oi.quantity) as total_sold
        FROM products p
        LEFT JOIN order_items oi ON p.id = oi.product_id
        GROUP BY p.id
        ORDER BY total_sold DESC
        LIMIT 5
    ");
    while($p = $res->fetch_assoc()) {
        $recommendations[] = $p;
    }
}

// Display recommendations
if(!empty($recommendations)){
    echo "<h3>Recommended for you</h3><div style='display:flex; gap:15px; flex-wrap:wrap;'>";
    foreach($recommendations as $r){
        echo "<div style='border:1px solid #ccc; padding:10px; border-radius:8px; width:180px; text-align:center;'>";
        echo "<img src='../assets/images/".$r['image']."' style='width:100%; height:auto;'><br>";
        echo "<strong>".$r['name']."</strong><br>";
        echo "KES ".$r['price']."<br>";
        echo "<a href='cart.php?add=".$r['id']."' style='background:#28a745;color:white;padding:5px 10px;border-radius:5px;text-decoration:none;'>Add to Cart</a>";
        echo "</div>";
    }
    echo "</div>";
}
?>