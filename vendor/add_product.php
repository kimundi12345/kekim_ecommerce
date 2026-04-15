<?php
session_start();
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];
$message = "";
$error_message = "";

// Handle form submission
if (isset($_POST['add'])) {
    // Escape input to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = (int)$_POST['stock'];
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    
    // Validate inputs
    if (empty($name)) {
        $error_message = "Product name is required!";
    } elseif (empty($category)) {
        $error_message = "Product category is required!";
    } elseif ($price <= 0) {
        $error_message = "Price must be greater than 0!";
    } elseif ($stock < 0) {
        $error_message = "Stock cannot be negative!";
    } else {
        // Handle image upload
        $image = "";
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && $_FILES['image']['name'] != "") {
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            $file_type = $_FILES['image']['type'];
            $file_size = $_FILES['image']['size'];
            
            if (in_array($file_type, $allowed_types)) {
                if ($file_size <= 5000000) { // 5MB limit
                    // Create directory if it doesn't exist
                    $upload_dir = "../assets/images/";
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    // Generate unique filename
                    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $image = time() . "_" . uniqid() . "." . $extension;
                    $upload_path = $upload_dir . $image;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        // Image uploaded successfully
                    } else {
                        $error_message = "Error uploading image. Please check folder permissions.";
                    }
                } else {
                    $error_message = "Image size too large. Maximum 5MB allowed.";
                }
            } else {
                $error_message = "Invalid image type. Only JPG, PNG, and WEBP are allowed.";
            }
        }
        
        // If no error, insert product
        if (empty($error_message)) {
            // Use default image if none uploaded
            if (empty($image)) {
                $image = "";
            }
            
            // ✅ FIXED: Added category to INSERT query
            $insert_query = "INSERT INTO products (name, price, stock, vendor_id, image, category, description, created_at) 
                             VALUES ('$name', '$price', '$stock', '$vendor_id', '$image', '$category', '$description', NOW())";
            
            if ($conn->query($insert_query)) {
                $message = "Product added successfully!";
                // Clear form data after successful submission
                $_POST = array();
                // Redirect to refresh the page and clear form
                echo "<script>setTimeout(function(){ window.location.href = 'add_product.php'; }, 2000);</script>";
            } else {
                $error_message = "Error adding product: " . $conn->error;
            }
        }
    }
}

// Get existing categories for dropdown
$categories_result = $conn->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category");
$existing_categories = [];
while($cat = $categories_result->fetch_assoc()) {
    $existing_categories[] = $cat['category'];
}
?>

<style>
.add-product-container {
    max-width: 700px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    text-align: center;
}

.page-header h1 {
    margin: 0 0 10px 0;
    color: white;
    font-size: 28px;
}

.page-header p {
    margin: 0;
    opacity: 0.9;
}

.form-container {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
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

.form-group label .required {
    color: #dc3545;
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40,167,69,0.1);
}

select.form-control {
    cursor: pointer;
    appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="%23555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>');
    background-repeat: no-repeat;
    background-position: right 12px center;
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
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    width: 100%;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40,167,69,0.3);
}

.btn-secondary {
    background: #6c757d;
    color: white;
    text-decoration: none;
    display: inline-block;
    text-align: center;
    margin-top: 15px;
    width: 100%;
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    border-left: 4px solid #28a745;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    border-left: 4px solid #dc3545;
}

.image-preview {
    margin-top: 15px;
    max-width: 200px;
}

.image-preview img {
    width: 100%;
    border-radius: 8px;
    border: 2px solid #28a745;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.info-text {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}

.info-text i {
    margin-right: 5px;
}

.or-divider {
    text-align: center;
    margin: 15px 0;
    position: relative;
}

.or-divider::before,
.or-divider::after {
    content: "";
    position: absolute;
    top: 50%;
    width: 45%;
    height: 1px;
    background: #ddd;
}

.or-divider::before {
    left: 0;
}

.or-divider::after {
    right: 0;
}

.or-divider span {
    background: white;
    padding: 0 10px;
    color: #999;
    font-size: 12px;
}

@media (max-width: 768px) {
    .add-product-container {
        padding: 10px;
    }
    
    .form-container {
        padding: 20px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>

<div class="add-product-container">
    
    <!-- Page Header -->
    <div class="page-header">
        <h1>➕ Add New Product</h1>
        <p>Add products to your store inventory</p>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if($message != ""): ?>
        <div class="alert alert-success">
            <strong>✅ Success!</strong> <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <?php if($error_message != ""): ?>
        <div class="alert alert-danger">
            <strong>❌ Error!</strong> <?php echo $error_message; ?>
        </div>
    <?php endif; ?>
    
    <!-- Add Product Form -->
    <div class="form-container">
        <form method="POST" enctype="multipart/form-data" id="productForm">
            <div class="form-row">
                <div class="form-group">
                    <label>Product Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" placeholder="Enter product name" required>
                </div>
                
                <div class="form-group">
                    <label>Price (KES) <span class="required">*</span></label>
                    <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>" placeholder="Enter price" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Stock Quantity <span class="required">*</span></label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>" placeholder="Enter stock quantity" required>
                    <div class="info-text"><i>ℹ️</i> Set to 0 if product is out of stock.</div>
                </div>
                
                <div class="form-group">
                    <label>Category <span class="required">*</span></label>
                    <?php if(!empty($existing_categories)): ?>
                    <select name="category" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach($existing_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($_POST['category']) && $_POST['category'] == $cat) ? 'selected' : ''; ?>>
                                <?php echo ucfirst(htmlspecialchars($cat)); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="other" <?php echo (isset($_POST['category']) && $_POST['category'] == 'other') ? 'selected' : ''; ?>>-- Other (Enter below) --</option>
                    </select>
                    <div class="info-text"><i>ℹ️</i> Select existing category or choose "Other" to enter new one.</div>
                    <?php endif; ?>
                    <input type="text" name="category_new" class="form-control" style="margin-top: 10px; <?php echo (!isset($_POST['category']) || $_POST['category'] != 'other') ? 'display:none;' : ''; ?>" placeholder="Enter new category" value="<?php echo isset($_POST['category_new']) ? htmlspecialchars($_POST['category_new']) : ''; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" placeholder="Enter product description (optional)"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                <div class="info-text"><i>ℹ️</i> Provide detailed information about your product.</div>
            </div>
            
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" onchange="previewImage(this)">
                <div class="info-text"><i>📷</i> Allowed formats: JPG, PNG, WEBP. Max size: 5MB</div>
                <div id="imagePreview" class="image-preview" style="display: none;">
                    <img id="previewImg" src="" alt="Preview">
                </div>
            </div>
            
            <button type="submit" name="add" class="btn btn-primary">➕ Add Product</button>
            
            <div class="or-divider">
                <span>or</span>
            </div>
            
            <a href="my_products.php" class="btn btn-secondary">← Back to My Products</a>
        </form>
    </div>
    
</div>

<script>
// Image preview function
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}

// Category dropdown handling
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.querySelector('select[name="category"]');
    const categoryNewInput = document.querySelector('input[name="category_new"]');
    
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            if (this.value === 'other') {
                categoryNewInput.style.display = 'block';
                categoryNewInput.required = true;
                categoryNewInput.focus();
                // Clear selected value so only new category is used
                this.value = '';
            } else {
                categoryNewInput.style.display = 'none';
                categoryNewInput.required = false;
                categoryNewInput.value = '';
            }
        });
    }
    
    // Form validation before submit
    const form = document.getElementById('productForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const categorySelect = document.querySelector('select[name="category"]');
            const categoryNewInput = document.querySelector('input[name="category_new"]');
            
            // If "other" was selected but no new category entered
            if (categorySelect && categorySelect.value === '' && categoryNewInput && categoryNewInput.style.display === 'block') {
                if (!categoryNewInput.value.trim()) {
                    e.preventDefault();
                    alert('Please enter a new category name or select an existing one.');
                    categoryNewInput.focus();
                    return false;
                }
                // Set the category value to the new category
                document.querySelector('input[name="category"]').value = categoryNewInput.value;
            }
        });
    }
});
</script>

<?php include("../includes/footer.php"); ?>