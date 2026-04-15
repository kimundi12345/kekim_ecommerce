<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id == 0) {
    header("Location: products.php");
    exit();
}

// Get product details
$product_query = $conn->query("
    SELECT p.*, v.shop_name as vendor_name 
    FROM products p
    LEFT JOIN vendors v ON p.vendor_id = v.id
    WHERE p.id = '$product_id'
");

if ($product_query->num_rows == 0) {
    header("Location: products.php");
    exit();
}

$product = $product_query->fetch_assoc();

// Get vendors for dropdown
$vendors = $conn->query("SELECT id, shop_name FROM vendors ORDER BY shop_name");

// Handle form submission
$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $vendor_id = (int)$_POST['vendor_id'];
    
    // Handle image upload
    $image_name = $product['image']; // Keep existing image by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $upload_dir = "../assets/images/";
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $extension;
            $upload_path = $upload_dir . $image_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if exists
                if (!empty($product['image']) && file_exists($upload_dir . $product['image'])) {
                    unlink($upload_dir . $product['image']);
                }
            } else {
                $error_message = "Error uploading image.";
                $image_name = $product['image'];
            }
        } else {
            $error_message = "Invalid image type. Only JPG, PNG, and WEBP are allowed.";
        }
    }
    
    // Remove image checkbox
    if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
        if (!empty($product['image']) && file_exists("../assets/images/" . $product['image'])) {
            unlink("../assets/images/" . $product['image']);
        }
        $image_name = '';
    }
    
    // Update product
    $update_query = "UPDATE products SET 
                     name = '$name',
                     
                     category = '$category',
                     price = '$price',
                     stock = '$stock',
                     vendor_id = '$vendor_id',
                     image = '$image_name'
                     WHERE id = '$product_id'";
    
    if ($conn->query($update_query)) {
        $success_message = "Product updated successfully!";
        
        // Refresh product data
        $product_query = $conn->query("
            SELECT p.*, v.shop_name as vendor_name 
            FROM products p
            LEFT JOIN vendors v ON p.vendor_id = v.id
            WHERE p.id = '$product_id'
        ");
        $product = $product_query->fetch_assoc();
    } else {
        $error_message = "Error updating product: " . $conn->error;
    }
}
?>

<style>
.edit-product-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.page-header h1 {
    margin: 0 0 10px 0;
    color: white;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
}

.form-container {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 100px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.current-image {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin: 10px 0;
    text-align: center;
}

.current-image img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    margin-top: 10px;
}

.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}

.checkbox-group input {
    width: auto;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: all 0.3s;
}

.btn-primary {
    background: #667eea;
    color: white;
}

.btn-primary:hover {
    background: #5a67d8;
    transform: translateY(-2px);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    justify-content: space-between;
}

.alert {
    padding: 15px;
    border-radius: 8px;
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

.image-preview {
    margin-top: 10px;
    max-width: 200px;
}

.image-preview img {
    width: 100%;
    border-radius: 8px;
    border: 2px solid #ddd;
}

.info-text {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        text-align: center;
    }
}
</style>

<div class="edit-product-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>✏️ Edit Product</h1>
        <p>Update product information and details</p>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    
    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Edit Form -->
    <div class="form-container">
        <form method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                <div class="info-text">Provide detailed product information to help customers make informed decisions.</div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($product['category'] ?? ''); ?>" placeholder="e.g., Electronics, Clothing, etc.">
                </div>
                
                <div class="form-group">
                    <label>Price (KES) *</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $product['price']; ?>" step="0.01" min="0" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Stock Quantity *</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" min="0" required>
                    <div class="info-text">Set to 0 if product is out of stock.</div>
                </div>
                
                <div class="form-group">
                    <label>Vendor *</label>
                    <select name="vendor_id" class="form-control" required>
                        <option value="">Select Vendor</option>
                        <?php while($vendor = $vendors->fetch_assoc()): ?>
                            <option value="<?php echo $vendor['id']; ?>" <?php echo $product['vendor_id'] == $vendor['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($vendor['shop_name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            
            <!-- Current Image -->
            <div class="form-group">
                <label>Product Image</label>
                <?php if(!empty($product['image'])): ?>
                    <div class="current-image">
                        <p>Current Image:</p>
                        <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="checkbox-group">
                            <input type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label for="remove_image">Remove current image</label>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="current-image">
                        <p>No image currently uploaded</p>
                    </div>
                <?php endif; ?>
                
                <label style="margin-top: 15px;">Upload New Image</label>
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                <div class="info-text">Allowed formats: JPG, PNG, WEBP. Max size: 5MB</div>
                
                <div id="imagePreview" class="image-preview" style="display: none;">
                    <p>New Image Preview:</p>
                    <img id="previewImg" src="" alt="Preview">
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <div>
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                    <a href="products.php" class="btn btn-secondary">← Back to Products</a>
                </div>
                <a href="?delete=<?php echo $product['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">🗑️ Delete Product</a>
            </div>
            
        </form>
    </div>
    
    <!-- Product Information Card -->
    <div class="form-container" style="margin-top: 20px; background: #f8f9fa;">
        <h3>📊 Product Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
                <strong>Product ID:</strong> <?php echo $product['id']; ?>
            </div>
            <div>
                <strong>Vendor:</strong> <?php echo htmlspecialchars($product['vendor_name'] ?? 'Unknown'); ?>
            </div>
            <div>
                <strong>Created:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
            </div>
            <div>
                <strong>Last Updated:</strong> <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
            </div>
        </div>
    </div>
    
</div>

<script>
// Image preview
document.querySelector('input[name="image"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Remove image checkbox - show/hide file upload
document.getElementById('remove_image')?.addEventListener('change', function(e) {
    const fileInput = document.querySelector('input[name="image"]');
    if (this.checked) {
        fileInput.disabled = true;
        fileInput.value = '';
        document.getElementById('imagePreview').style.display = 'none';
    } else {
        fileInput.disabled = false;
    }
});
</script>

<?php include("../includes/footer.php"); ?>