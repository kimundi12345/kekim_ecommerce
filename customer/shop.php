<?php
include("../config/db.php");
include("../includes/header.php");
include("recommendations.php"); 

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
/* Enhanced styling without changing structure */
.shop-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    padding: 20px 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.shop-header h2 {
    margin: 0;
    font-size: 28px;
    font-weight: bold;
}

.shop-header h2::before {
    content: "🛍️ ";
    font-size: 24px;
}

.cart-icon {
    position: relative;
    cursor: pointer;
    background: rgba(255,255,255,0.2);
    padding: 10px 20px;
    border-radius: 50px;
    transition: all 0.3s;
    font-size: 16px;
    font-weight: bold;
}

.cart-icon:hover {
    background: rgba(255,255,255,0.3);
    transform: scale(1.05);
}

.cart-icon::before {
    content: "🛒 ";
    font-size: 18px;
}

.cart-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    padding: 4px 9px;
    font-size: 12px;
    font-weight: bold;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

.products-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    padding: 10px;
}

.product-card {
    border: none;
    padding: 20px;
    margin: 0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    width: 260px;
    display: inline-block;
    text-align: center;
    background: white;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.product-image {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 15px;
    transition: transform 0.3s;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-title {
    font-size: 18px;
    font-weight: bold;
    margin: 10px 0;
    color: #333;
}

.product-price {
    font-size: 22px;
    font-weight: bold;
    color: #28a745;
    margin: 8px 0;
}

.product-price::before {
    content: "KES ";
    font-size: 14px;
}

.product-category {
    display: inline-block;
    background: #f0f0f0;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    color: #666;
    margin: 8px 0;
}

.product-stock {
    font-size: 13px;
    margin: 8px 0;
}

.stock-available {
    color: #28a745;
    font-weight: bold;
}

.out-of-stock {
    color: #dc3545;
    font-weight: bold;
    background: #ffeaea;
    display: inline-block;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.btn-add-cart {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 50px;
    display: inline-block;
    font-weight: bold;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    font-size: 14px;
}

.btn-add-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40,167,69,0.3);
}

.btn-add-cart::before {
    content: "➕ ";
}

.btn-disabled {
    background: #ccc;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-disabled:hover {
    transform: none;
    box-shadow: none;
}

.empty-cart-msg {
    text-align: center;
    padding: 40px;
    color: #999;
}

@media (max-width: 768px) {
    .shop-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
        padding: 15px 20px;
    }
    
    .product-card {
        width: calc(50% - 20px);
        min-width: 160px;
        padding: 15px;
    }
    
    .product-image {
        width: 120px;
        height: 120px;
    }
    
    .product-title {
        font-size: 14px;
    }
    
    .product-price {
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .product-card {
        width: 100%;
    }
}
</style>

<!-- 🛒 HEADER WITH CART COUNT -->
<div class="shop-header">
    <h2>Products</h2>

    <div class="cart-icon">
        Cart
        <span class="cart-badge">
            <?php echo $cart_count; ?>
        </span>
    </div>
</div>

<div class="products-grid">
<?php
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
<div class="product-card">
    <?php if(file_exists("../assets/images/" . $row['image']) && !empty($row['image'])): ?>
        <img src="../assets/images/<?php echo $row['image']; ?>" 
             alt="<?php echo $row['name']; ?>" 
             class="product-image">
    <?php else: ?>
        <img src="../assets/images/default-product.png" 
             alt="Default Product" 
             class="product-image">
    <?php endif; ?>

    <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
    <div class="product-price"><?php echo number_format($row['price'], 2); ?></div>
    
    <?php if(!empty($row['category'])): ?>
        <span class="product-category">📂 <?php echo htmlspecialchars($row['category']); ?></span>
    <?php endif; ?>
    
    <?php if($row['stock'] <= 0): ?>
        <div class="out-of-stock">❌ Out of Stock</div>
    <?php else: ?>
        <div class="product-stock stock-available">✓ In Stock: <?php echo $row['stock']; ?> units</div>
        <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn-add-cart">Add to Cart</a>
    <?php endif; ?>
</div>
    
<?php 
    }
} else {
    echo '<div class="empty-cart-msg"><p>No products available at the moment.</p></div>';
}
?>
</div>

<?php 
include("../includes/footer.php");
?>