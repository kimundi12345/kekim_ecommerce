<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$vendor_id = $_SESSION['vendor_id'];

$product = $conn->query("SELECT * FROM products WHERE id='$id' AND vendor_id='$vendor_id'")->fetch_assoc();

$message = "";

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
        $conn->query("UPDATE products SET name='$name', price='$price', stock='$stock', image='$image' WHERE id='$id'");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price', stock='$stock' WHERE id='$id'");
    }

    $message = "Product updated successfully!";
    $product = $conn->query("SELECT * FROM products WHERE id='$id' AND vendor_id='$vendor_id'")->fetch_assoc();
}
?>

<h2>Edit Product</h2>

<?php if($message != "") echo "<div class='card'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br>
    <input type="number" name="price" value="<?php echo $product['price']; ?>" required><br>
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required><br>
    <input type="file" name="image"><br>
    <button name="update">Update Product</button>
</form>

<?php include("../includes/footer.php"); ?>