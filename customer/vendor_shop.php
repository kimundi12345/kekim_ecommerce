<?php 
include("../includes/header.php");
include("../config/db.php");

$vendor_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : 0;

// Get vendor details
$vendor_query = "SELECT * FROM vendors WHERE id = '$vendor_id'";
$vendor_result = $conn->query($vendor_query);

if($vendor_result->num_rows == 0) {
    echo "<p>Vendor not found.</p>";
    include("../includes/footer.php");
    exit();
}

$vendor = $vendor_result->fetch_assoc();
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div style="max-width:1200px; margin:0 auto; padding:20px;">
    <div style="background:#f8f9fa; padding:20px; border-radius:10px; margin-bottom:30px;">
        <h2><?php echo htmlspecialchars($vendor['shop_name']); ?></h2>
       
        <p><strong>📞 Contact:</strong> <?php echo htmlspecialchars($vendor['phone']); ?></p>
        <p><strong>📧 Email:</strong> <?php echo htmlspecialchars($vendor['email']); ?></p>
        
        <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $vendor['latitude']; ?>,<?php echo $vendor['longitude']; ?>" 
           target="_blank" 
           style="background:#28a745; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;">
            🗺️ Get Directions
        </a>
    </div>
    
    <h3>Our Products</h3>
    
    <?php
    // Get products for this vendor
    $sql = "SELECT * FROM products WHERE vendor_id = '$vendor_id' AND stock > 0 ORDER BY created_at DESC";
    $result = $conn->query($sql);
    ?>
    
    <div class="products-grid" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(250px, 1fr)); gap:20px;">
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($product = $result->fetch_assoc()): ?>
                <div class="product-card" style="border:1px solid #ddd; border-radius:8px; padding:15px; text-align:center;">
                    <?php if($product['image']): ?>
                        <img src="../assets/images/<?php echo $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="width:100%; height:200px; object-fit:cover; border-radius:5px;">
                    <?php endif; ?>
                    
                    <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                    <p style="color:#28a745; font-size:20px; font-weight:bold;">KES <?php echo number_format($product['price'], 2); ?></p>
                    <p>Stock: <?php echo $product['stock']; ?> units</p>
                    
                    <a href="cart.php?add=<?php echo $product['id']; ?>" 
                       style="background:#007bff; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;">
                        Add to Cart
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products available from this vendor.</p>
        <?php endif; ?>
    </div>
</div>

<?php include("../includes/footer.php"); ?>