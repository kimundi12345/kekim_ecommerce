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

<h2>My Products</h2>
<div class="grid">
<?php while($p = $result->fetch_assoc()): ?>
    <div class="card">
        <img src="../assets/images/<?php echo $p['image']; ?>" height="150"><br>
        <h3><?php echo $p['name']; ?></h3>
        <p>Price: KES <?php echo $p['price']; ?></p>
        <form method="POST" style="text-align:center;">
            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
            <input type="number" name="stock" value="<?php echo $p['stock']; ?>" style="width:60px;">
            <button name="update_stock">Update Stock</button>
        </form>
        <a href="edit_product.php?id=<?php echo $p['id']; ?>">Edit</a>
        <a href="delete_product.php?id=<?php echo $p['id']; ?>">Delete</a>
    </div>
<?php endwhile; ?>
</div>

<?php include("../includes/footer.php"); ?>