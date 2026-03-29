<?php
include("../includes/header.php");
include("../config/db.php");

if (!isset($_SESSION['vendor_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $vendor_id = $_SESSION['vendor_id'];

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/" . $image);
    } else {
        $image = "default.png"; // fallback image
    }

    $conn->query("INSERT INTO products (name, price, stock, vendor_id, image) VALUES ('$name','$price','$stock','$vendor_id','$image')");
    $message = "Product added successfully!";
}
?>

<h2>Add Product</h2>

<?php if($message != "") echo "<div class='card'>$message</div>"; ?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product Name" required><br>
    <input type="number" name="price" placeholder="Price" required><br>
    <input type="number" name="stock" placeholder="Stock" required><br>
    <input type="file" name="image"><br>
    <button name="add">Add Product</button>
</form>

<?php include("../includes/footer.php"); ?>