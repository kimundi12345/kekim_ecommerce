<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$success_message = "";
$error_message = "";

// Handle single product stock update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_stock'])) {
    $product_id = (int)$_POST['update_stock'];
    
    if(isset($_POST['stock'][$product_id])) {
        $new_stock = (int)$_POST['stock'][$product_id];
        
        $update_query = "UPDATE products SET stock = '$new_stock' WHERE id = '$product_id' AND vendor_id = '$vendor_id'";
        
        if ($conn->query($update_query)) {
            $success_message = "Stock updated successfully!";
        } else {
            $error_message = "Error updating stock: " . $conn->error;
        }
    } else {
        $error_message = "Stock value not found";
    }
}

// Handle bulk update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bulk_update'])) {
    $success_count = 0;
    
    if(isset($_POST['stock']) && is_array($_POST['stock'])) {
        foreach($_POST['stock'] as $product_id => $new_stock) {
            $product_id = (int)$product_id;
            $new_stock = (int)$new_stock;
            
            $update_query = "UPDATE products SET stock = '$new_stock' WHERE id = '$product_id' AND vendor_id = '$vendor_id'";
            
            if ($conn->query($update_query)) {
                $success_count++;
            }
        }
        
        if($success_count > 0) {
            $success_message = "$success_count product(s) updated successfully!";
        } else {
            $error_message = "No products were updated.";
        }
    } else {
        $error_message = "No stock data received.";
    }
}

// Get out of stock products (stock = 0)
$out_of_stock_query = $conn->query("
    SELECT * FROM products 
    WHERE vendor_id = '$vendor_id' AND stock = 0
    ORDER BY name ASC
");

// Get low stock products (stock between 1 and 10)
$low_stock_query = $conn->query("
    SELECT * FROM products 
    WHERE vendor_id = '$vendor_id' AND stock > 0 AND stock <= 10
    ORDER BY stock ASC
");

// Get normal stock products (stock > 10)
$normal_stock_result = $conn->query("
    SELECT COUNT(*) as count FROM products 
    WHERE vendor_id = '$vendor_id' AND stock > 10
");

// Check if query was successful
if($normal_stock_result) {
    $normal_stock_count = $normal_stock_result->fetch_assoc()['count'];
} else {
    $normal_stock_count = 0;
}

// Get total products
$total_products_result = $conn->query("
    SELECT COUNT(*) as total FROM products 
    WHERE vendor_id = '$vendor_id'
");

if($total_products_result) {
    $total_products = $total_products_result->fetch_assoc()['total'];
} else {
    $total_products = 0;
}

$low_stock_count = $low_stock_query->num_rows;
$out_of_stock_count = $out_of_stock_query->num_rows;
?>

<style>
.low-stock-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0 0 10px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 36px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.stat-card.critical .stat-number { color: #dc3545; }
.stat-card.warning .stat-number { color: #ffc107; }
.stat-card.success .stat-number { color: #28a745; }

.product-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.product-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
    border-bottom: 2px solid #dee2e6;
}

.product-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.product-table tr:hover {
    background: #f8f9fa;
}

.product-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
}

.stock-input {
    width: 80px;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 5px;
    text-align: center;
}

.stock-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 5px;
    font-weight: bold;
    font-size: 12px;
}

.stock-critical {
    background: #dc3545;
    color: white;
}

.stock-low {
    background: #ffc107;
    color: #333;
}

.stock-normal {
    background: #28a745;
    color: white;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.alert {
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}

.quick-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .product-table {
        font-size: 12px;
    }
    
    .product-table th,
    .product-table td {
        padding: 8px;
    }
    
    .stock-input {
        width: 60px;
    }
}
</style>

<div class="low-stock-container">
    
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>⚠️ Low Stock Management</h1>
        <p>Monitor and update products with low inventory levels</p>
    </div>
    
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card critical">
            <div class="stat-label">Critical Stock (0 units)</div>
            <div class="stat-number"><?php echo $out_of_stock_count; ?></div>
            <small>Out of stock products</small>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-label">Low Stock (1-10 units)</div>
            <div class="stat-number"><?php echo $low_stock_count; ?></div>
            <small>Products needing attention</small>
        </div>
        
        <div class="stat-card success">
            <div class="stat-label">Normal Stock (>10 units)</div>
            <div class="stat-number"><?php echo isset($normal_stock_count) ? $normal_stock_count : 0; ?></div>
            <small>Well stocked products</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-number" style="color:green;"><?php echo $total_products; ?></div>
            <small>All products in your store</small>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="add_product.php" class="btn btn-success">➕ Add New Product</a>
        <a href="my_products.php" class="btn btn-primary"> View All Products</a>
        <button onclick="window.location.reload()" class="btn btn-secondary">🔄 Refresh</button>
    </div>
    
    <!-- Out of Stock Products -->
    <?php if($out_of_stock_count > 0): ?>
        <h3 style="margin-bottom: 15px;">🚫 Out of Stock Products</h3>
        <div style="overflow-x: auto;">
            <form method="POST" action="">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Current Stock</th>
                            <th>Update Stock</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <?php 
                            // Reset the query
                            $out_of_stock_query = $conn->query("
                                SELECT * FROM products 
                                WHERE vendor_id = '$vendor_id' AND stock = 0
                                ORDER BY name ASC
                            ");
                            while($product = $out_of_stock_query->fetch_assoc()): 
                            ?>
                                <tr style="background: #fff3cd;">
                                    <tr>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <?php if($product['image']): ?>
                                                <img src="../assets/images/<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                            <?php else: ?>
                                                <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                    📦
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                                <small style="color: #dc3545;">⚠️ Out of stock</small>
                                            </div>
                                        </div>
                                     </div>
                                     <td><?php echo htmlspecialchars($product['category'] ?? ''); ?></td>
                                    <td class="revenue-positive">KES <?php echo number_format($product['price'], 2); ?></td>
                                    <td>
                                        <span class="stock-badge stock-critical">0 units</span>
                                    </td>
                                    <td>
                                        <input type="number" name="stock[<?php echo $product['id']; ?>]" class="stock-input" value="0" min="0" step="1">
                                    </td>
                                    <td>
                                        <button type="submit" name="update_stock" value="<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 5px 10px;">Update</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <div style="margin-top: 15px; text-align: right;">
                        <button type="submit" name="bulk_update" class="btn btn-success">Update All Selected Products</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
        
        <!-- Low Stock Products -->
        <?php if($low_stock_count > 0): ?>
            <h3 style="margin: 30px 0 15px 0;">⚠️ Low Stock Products (1-10 units)</h3>
            <div style="overflow-x: auto;">
                <form method="POST" action="">
                    <table class="product-table">
                        <thead>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Current Stock</th>
                                <th>Suggested Restock</th>
                                <th>Update Stock</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                <?php 
                                // Reset the query
                                $low_stock_query = $conn->query("
                                    SELECT * FROM products 
                                    WHERE vendor_id = '$vendor_id' AND stock > 0 AND stock <= 10
                                    ORDER BY stock ASC
                                ");
                                while($product = $low_stock_query->fetch_assoc()): 
                                    $suggested_restock = $product['stock'] <= 3 ? 50 : 20;
                                    $stock_class = $product['stock'] <= 3 ? 'stock-critical' : 'stock-low';
                                ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <?php if($product['image']): ?>
                                                    <img src="../assets/images/<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                                <?php else: ?>
                                                    <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                                        📦
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                                    <small style="color: <?php echo $product['stock'] <= 3 ? '#dc3545' : '#ffc107'; ?>;">
                                                        <?php echo $product['stock'] <= 3 ? 'Critical stock' : 'Low stock'; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['category'] ?? ''); ?></td>
                                        <td class="revenue-positive">KES <?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <span class="stock-badge <?php echo $stock_class; ?>">
                                                <?php echo $product['stock']; ?> units
                                            </span>
                                        </td>
                                        <td>
                                            <span style="color: #28a745;">+<?php echo $suggested_restock; ?> units</span>
                                        </td>
                                        <td>
                                            <input type="number" name="stock[<?php echo $product['id']; ?>]" class="stock-input" value="<?php echo $product['stock']; ?>" min="0" step="1">
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 5px;">
                                                <button type="submit" name="update_stock" value="<?php echo $product['id']; ?>" class="btn btn-primary" style="padding: 5px 10px;">Update</button>
                                                <button type="button" onclick="quickRestock(<?php echo $product['id']; ?>, <?php echo $product['stock'] + $suggested_restock; ?>)" class="btn btn-success" style="padding: 5px 10px;">Quick Restock</button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <div style="margin-top: 15px; text-align: right;">
                            <button type="submit" name="bulk_update" class="btn btn-success">Update All Selected Products</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
            
            <!-- No Low Stock Products -->
            <?php if($low_stock_count == 0 && $out_of_stock_count == 0): ?>
                <div class="alert alert-success" style="text-align: center; padding: 40px;">
                    <h3>🎉 Great News!</h3>
                    <p>All your products are well stocked. No low stock items to report.</p>
                    <a href="my_products.php" class="btn btn-primary" style="margin-top: 15px;">View All Products</a>
                </div>
            <?php endif; ?>
            
            <!-- Restock Recommendations -->
            <?php if($low_stock_count > 0 || $out_of_stock_count > 0): ?>
                <div class="alert alert-warning" style="margin-top: 30px;">
                    <h4>📋 Restock Recommendations</h4>
                    <ul>
                        <li><strong>Critical items (0 units):</strong> Restock immediately to avoid lost sales</li>
                        <li><strong>Low stock items (1-10 units):</strong> Restock soon to maintain inventory levels</li>
                        <li><strong>Suggested restock quantity:</strong> 20-50 units for fast-moving products, 10-20 for slow-moving</li>
                        <li>Consider setting up automatic reorder points for frequently sold items</li>
                    </ul>
                </div>
            <?php endif; ?>
            
        </div>
        
        <script>
        function quickRestock(productId, newStock) {
            if(confirm('Quick restock to ' + newStock + ' units?')) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                
                var input1 = document.createElement('input');
                input1.type = 'hidden';
                input1.name = 'update_stock';
                input1.value = productId;
                form.appendChild(input1);
                
                var input2 = document.createElement('input');
                input2.type = 'hidden';
                input2.name = 'stock[' + productId + ']';
                input2.value = newStock;
                form.appendChild(input2);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
        </script>
        
        <?php include("../includes/footer.php"); ?>