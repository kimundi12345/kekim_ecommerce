<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Handle inline stock update
if(isset($_POST['update_stock'])) {
    $prod_id = $_POST['product_id'];
    $new_stock = $_POST['stock'];
    $conn->query("UPDATE products SET stock='$new_stock' WHERE id='$prod_id' AND vendor_id='$vendor_id'");
    echo "<script>alert('Stock updated!');</script>";
}

$result = $conn->query("SELECT * FROM products WHERE vendor_id='$vendor_id'");
?>

<style>
/* Enhanced styling without changing functionality */
.products-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    text-align: center;
}

.products-header h2 {
    margin: 0 0 10px 0;
    font-size: 28px;
}

.products-header h2::before {
    content: "📦 ";
}

.products-header p {
    margin: 0;
    opacity: 0.9;
}

.stats-bar {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.stat-badge {
    background: white;
    padding: 10px 20px;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    font-weight: bold;
}

.stat-badge span {
    color: #667eea;
    font-size: 20px;
    margin-right: 5px;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin: 20px 0;
}

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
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
    background: linear-gradient(90deg, #667eea, #764ba2, #28a745);
}

.product-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-image-placeholder {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: #999;
}

.product-info {
    padding: 20px;
}

.product-title {
    font-size: 18px;
    font-weight: bold;
    margin: 0 0 10px 0;
    color: #333;
}

.product-price {
    font-size: 22px;
    font-weight: bold;
    color: #28a745;
    margin: 10px 0;
}

.product-price::before {
    content: "KES ";
    font-size: 14px;
}

.product-stock {
    margin: 10px 0;
    padding: 5px 10px;
    border-radius: 20px;
    display: inline-block;
    font-size: 12px;
    font-weight: bold;
}

.stock-high {
    background: #d4edda;
    color: #155724;
}

.stock-low {
    background: #fff3cd;
    color: #856404;
}

.stock-out {
    background: #f8d7da;
    color: #721c24;
}

.stock-form {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 15px 0;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.stock-input {
    width: 80px;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    text-align: center;
    font-size: 14px;
}

.stock-input:focus {
    outline: none;
    border-color: #667eea;
}

.btn-update {
    background: #28a745;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-update:hover {
    background: #218838;
    transform: translateY(-2px);
}

.product-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.btn-edit {
    flex: 1;
    background: #ffc107;
    color: #333;
    padding: 8px;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-edit:hover {
    background: #e0a800;
    transform: translateY(-2px);
}

.btn-delete {
    flex: 1;
    background: #dc3545;
    color: white;
    padding: 8px;
    text-align: center;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-delete:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 15px;
    margin: 30px 0;
}

.empty-state .icon {
    font-size: 64px;
    margin-bottom: 20px;
}

.empty-state h3 {
    margin-bottom: 15px;
    color: #333;
}

.empty-state p {
    color: #666;
    margin-bottom: 20px;
}

.btn-add {
    display: inline-block;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40,167,69,0.3);
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .stats-bar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .stat-badge {
        text-align: center;
    }
    
    .stock-form {
        flex-wrap: wrap;
    }
    
    .stock-input {
        flex: 1;
    }
}
</style>

<div class="products-header">
    <h2>My Products</h2>
    <p>Manage your product inventory and listings</p>
</div>

<?php
// Calculate statistics
$total_products = $result->num_rows;
$total_stock = 0;
$low_stock_count = 0;
$out_of_stock_count = 0;

// Reset result pointer to display products
$result->data_seek(0);
while($p = $result->fetch_assoc()) {
    $total_stock += $p['stock'];
    if($p['stock'] <= 5 && $p['stock'] > 0) $low_stock_count++;
    if($p['stock'] == 0) $out_of_stock_count++;
}
$result->data_seek(0);
?>

<div class="stats-bar">
    <div class="stat-badge">
        <span>📦</span> Total Products: <?php echo $total_products; ?>
    </div>
    <div class="stat-badge">
        <span>📊</span> Total Stock: <?php echo $total_stock; ?> units
    </div>
    <div class="stat-badge">
        <span>⚠️</span> Low Stock: <?php echo $low_stock_count; ?>
    </div>
    <div class="stat-badge">
        <span>❌</span> Out of Stock: <?php echo $out_of_stock_count; ?>
    </div>
</div>

<div class="products-grid">
<?php if($result->num_rows > 0): ?>
    <?php while($p = $result->fetch_assoc()): 
        // Determine stock status class
        if($p['stock'] == 0) {
            $stock_class = 'stock-out';
            $stock_status = 'Out of Stock';
        } elseif($p['stock'] <= 5) {
            $stock_class = 'stock-low';
            $stock_status = 'Low Stock';
        } else {
            $stock_class = 'stock-high';
            $stock_status = 'In Stock';
        }
    ?>
    <div class="product-card">
        <?php if(!empty($p['image']) && file_exists("../assets/images/".$p['image'])): ?>
            <img src="../assets/images/<?php echo $p['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($p['name']); ?>">
        <?php else: ?>
            <div class="product-image-placeholder">
                📦
            </div>
        <?php endif; ?>
        
        <div class="product-info">
            <h3 class="product-title"><?php echo htmlspecialchars($p['name']); ?></h3>
            <div class="product-price"><?php echo number_format($p['price'], 2); ?></div>
            <div class="product-stock <?php echo $stock_class; ?>">
                <?php echo $stock_status; ?>: <?php echo $p['stock']; ?> units
            </div>
            
            <form method="POST" class="stock-form">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <input type="number" name="stock" value="<?php echo $p['stock']; ?>" class="stock-input" min="0">
                <button type="submit" name="update_stock" class="btn-update">🔄 Update Stock</button>
            </form>
            
            <div class="product-actions">
                <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn-edit">✏️ Edit</a>
                <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="empty-state">
        <div class="icon">📦</div>
        <h3>No Products Yet</h3>
        <p>You haven't added any products to your store.</p>
        <a href="add_product.php" class="btn-add">➕ Add Your First Product</a>
    </div>
<?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>