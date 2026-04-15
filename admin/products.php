<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Handle product deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $product_id = (int)$_GET['delete'];
    
    // Get product image to delete from server
    $img_result = $conn->query("SELECT image FROM products WHERE id = '$product_id'");
    if ($img_result && $img_result->num_rows > 0) {
        $product_img = $img_result->fetch_assoc();
        if (!empty($product_img['image']) && file_exists("../assets/images/" . $product_img['image'])) {
            unlink("../assets/images/" . $product_img['image']);
        }
    }
    
    // Delete product
    $delete_query = "DELETE FROM products WHERE id = '$product_id'";
    if ($conn->query($delete_query)) {
        $success_message = "Product deleted successfully!";
    } else {
        $error_message = "Error deleting product: " . $conn->error;
    }
}

// Get filter and search parameters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';
$vendor_filter = isset($_GET['vendor']) ? (int)$_GET['vendor'] : 0;
$stock_filter = isset($_GET['stock']) ? $_GET['stock'] : '';

// Build query
$where_clauses = [];
if ($search) {
    $where_clauses[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}
if ($category) {
    $where_clauses[] = "p.category = '$category'";
}
if ($vendor_filter > 0) {
    $where_clauses[] = "p.vendor_id = '$vendor_filter'";
}
if ($stock_filter == 'low') {
    $where_clauses[] = "p.stock <= 5 AND p.stock > 0";
} elseif ($stock_filter == 'out') {
    $where_clauses[] = "p.stock = 0";
} elseif ($stock_filter == 'instock') {
    $where_clauses[] = "p.stock > 0";
}

$where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Get products with vendor info
$result = $conn->query("
    SELECT p.*, v.shop_name as vendor_name 
    FROM products p
    LEFT JOIN vendors v ON p.vendor_id = v.id
    $where_sql
    ORDER BY p.id DESC
");

// Get categories for filter
$categories = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''");

// Get vendors for filter
$vendors = $conn->query("SELECT id, shop_name FROM vendors ORDER BY shop_name");

// Get statistics
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_out_of_stock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock = 0")->fetch_assoc()['total'];
$total_low_stock = $conn->query("SELECT COUNT(*) as total FROM products WHERE stock <= 5 AND stock > 0")->fetch_assoc()['total'];
?>

<style>
.products-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.page-header h1 {
    margin: 0;
    color: white;
}

.page-header .btn-add {
    background: #28a745;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s;
}

.page-header .btn-add:hover {
    background: #218838;
    transform: translateY(-2px);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 14px;
}

.filter-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-form {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.filter-group {
    flex: 1;
    min-width: 150px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

.btn-filter {
    background: #667eea;
    color: white;
    padding: 8px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.btn-filter:hover {
    background: #5a67d8;
}

.btn-reset {
    background: #6c757d;
    color: white;
    padding: 8px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.products-table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.products-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: bold;
    color: #555;
    border-bottom: 2px solid #dee2e6;
}

.products-table td {
    padding: 15px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.products-table tr:hover {
    background: #f8f9fa;
}

.product-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 5px;
}

.stock-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: bold;
}

.stock-critical {
    background: #dc3545;
    color: white;
}

.stock-low {
    background: #ffc107;
    color: #333;
}

.stock-ok {
    background: #28a745;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-sm {
    padding: 5px 12px;
    font-size: 12px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
}

.btn-edit {
    background: #ffc107;
    color: #333;
}

.btn-edit:hover {
    background: #e0a800;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
}

.btn-view {
    background: #17a2b8;
    color: white;
}

.btn-view:hover {
    background: #138496;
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

@media (max-width: 768px) {
    .products-table {
        font-size: 12px;
    }
    
    .products-table th,
    .products-table td {
        padding: 8px;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .filter-form {
        flex-direction: column;
    }
    
    .filter-group {
        width: 100%;
    }
}
</style>

<div class="products-container">
    
    <?php if(isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <h1> Products Management</h1>
        <a href="#" class="btn-add">➕</a>
    </div>
    
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Products</div>
            <div class="stat-number" style="color: #dc3545;"><?php echo $total_products; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Low Stock (≤5 units)</div>
            <div class="stat-number" style="color: #ffc107;"><?php echo $total_low_stock; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Out of Stock</div>
            <div class="stat-number" style="color: #dc3545;"><?php echo $total_out_of_stock; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">In Stock</div>
            <div class="stat-number" style="color: #28a745;"><?php echo $total_products - $total_out_of_stock; ?></div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label>Search</label>
                <input type="text" name="search" placeholder="Product name..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-group">
                <label>Category</label>
                <select name="category">
                    <option value="">All Categories</option>
                    <?php while($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($cat['category']); ?>" <?php echo $category == $cat['category'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Vendor</label>
                <select name="vendor">
                    <option value="0">All Vendors</option>
                    <?php 
                    $vendors = $conn->query("SELECT id, shop_name FROM vendors ORDER BY shop_name");
                    while($vendor = $vendors->fetch_assoc()): ?>
                        <option value="<?php echo $vendor['id']; ?>" <?php echo $vendor_filter == $vendor['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($vendor['shop_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Stock Status</label>
                <select name="stock">
                    <option value="">All</option>
                    <option value="instock" <?php echo $stock_filter == 'instock' ? 'selected' : ''; ?>>In Stock</option>
                    <option value="low" <?php echo $stock_filter == 'low' ? 'selected' : ''; ?>>Low Stock (≤5)</option>
                    <option value="out" <?php echo $stock_filter == 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="filter-group">
                <button type="submit" class="btn-filter">Apply Filters</button>
                <a href="products.php" class="btn-reset">Reset</a>
            </div>
        </form>
    </div>
    
    <!-- Products Table -->
    <?php if($result && $result->num_rows > 0): ?>
        <div style="overflow-x: auto;">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Vendor</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($product = $result->fetch_assoc()): 
                        $stock_class = $product['stock'] == 0 ? 'stock-critical' : ($product['stock'] <= 5 ? 'stock-low' : 'stock-ok');
                    ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <?php if($product['image']): ?>
                                    <img src="../assets/images/<?php echo $product['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="product-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">📦</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                <small style="color: #999;"><?php echo substr(htmlspecialchars($product['description'] ?? ''), 0, 50); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($product['category'] ?? 'Uncategorized'); ?></td>
                            <td style="color: #28a745; font-weight: bold;">KES <?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <span class="stock-badge <?php echo $stock_class; ?>">
                                    <?php echo $product['stock']; ?> units
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($product['vendor_name'] ?? 'Unknown'); ?></td>
                            <td class="action-buttons">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-sm btn-edit">✏️ Edit</a>
                                <a href="view_product.php?id=<?php echo $product['id']; ?>" class="btn-sm btn-view">👁️ View</a>
                                <a href="?delete=<?php echo $product['id']; ?>&<?php echo http_build_query($_GET); ?>" 
                                   class="btn-sm btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                    🗑️ Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 60px; background: white; border-radius: 10px;">
            <p style="font-size: 18px; color: #999;">No products found.</p>
            <a href="add_product.php" class="btn-add" style="display: inline-block; margin-top: 15px;">Add Your First Product</a>
        </div>
    <?php endif; ?>
    
</div>

<?php include("../includes/footer.php"); ?>