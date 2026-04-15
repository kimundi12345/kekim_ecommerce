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

// Display recommendations with enhanced styling
if(!empty($recommendations)){
    ?>
    <style>
    .recommendations-section {
        margin-top: 40px;
        padding: 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .recommendations-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #dee2e6;
    }
    
    .recommendations-header h3 {
        margin: 0;
        font-size: 24px;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .recommendations-header::before {
        content: "🎯";
        font-size: 28px;
    }
    
    .recommendations-grid {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .rec-card {
        background: white;
        border: none;
        padding: 15px;
        border-radius: 15px;
        width: 200px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        position: relative;
        overflow: hidden;
    }
    
    .rec-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .rec-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2, #28a745);
    }
    
    .rec-image {
        width: 100%;
        height: 140px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 12px;
        transition: transform 0.3s;
    }
    
    .rec-card:hover .rec-image {
        transform: scale(1.05);
    }
    
    .rec-name {
        font-size: 16px;
        font-weight: bold;
        color: #333;
        margin: 10px 0 5px;
        display: block;
    }
    
    .rec-category {
        display: inline-block;
        background: #f0f0f0;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        color: #666;
        margin: 5px 0;
    }
    
    .rec-price {
        font-size: 18px;
        font-weight: bold;
        color: #28a745;
        margin: 8px 0;
    }
    
    .rec-price::before {
        content: "KES ";
        font-size: 12px;
    }
    
    .rec-stock {
        font-size: 11px;
        margin: 5px 0;
        color: #666;
    }
    
    .rec-stock span {
        font-weight: bold;
        color: #28a745;
    }
    
    .btn-rec-add {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 8px 15px;
        border-radius: 50px;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        display: inline-block;
        transition: all 0.3s;
        margin-top: 8px;
    }
    
    .btn-rec-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(40,167,69,0.3);
    }
    
    .btn-rec-add::before {
        content: "➕ ";
    }
    
    @media (max-width: 768px) {
        .recommendations-grid {
            gap: 15px;
        }
        
        .rec-card {
            width: calc(50% - 15px);
            min-width: 160px;
        }
        
        .rec-image {
            height: 120px;
        }
        
        .rec-name {
            font-size: 14px;
        }
        
        .rec-price {
            font-size: 16px;
        }
    }
    
    @media (max-width: 480px) {
        .rec-card {
            width: 100%;
        }
    }
    </style>
    
    <div class="recommendations-section">
        <div class="recommendations-header">
            <h3>Recommended for you</h3>
        </div>
        <div class="recommendations-grid">
            <?php foreach($recommendations as $r): ?>
            <div class="rec-card">
                <?php if(file_exists("../assets/images/".$r['image']) && !empty($r['image'])): ?>
                    <img src="../assets/images/<?php echo $r['image']; ?>" class="rec-image" alt="<?php echo htmlspecialchars($r['name']); ?>">
                <?php else: ?>
                    <img src="../assets/images/default-product.png" class="rec-image" alt="Product">
                <?php endif; ?>
                <strong class="rec-name"><?php echo htmlspecialchars($r['name']); ?></strong>
                <?php if(!empty($r['category'])): ?>
                    <div class="rec-category">📂 <?php echo htmlspecialchars($r['category']); ?></div>
                <?php endif; ?>
                <div class="rec-price"><?php echo number_format($r['price'], 2); ?></div>
                <div class="rec-stock">Stock: <span><?php echo $r['stock']; ?></span> units</div>
                <a href="cart.php?add=<?php echo $r['id']; ?>" class="btn-rec-add">Add to Cart</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
?>