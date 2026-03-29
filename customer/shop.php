<?php
include("../config/db.php");
include("../includes/header.php");
include("recommendations.php"); 


$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<link rel="stylesheet" href="../assets/css/style.css">

<!-- 🛒 HEADER WITH CART COUNT -->
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#007bff;
    color:white;
    padding:15px 20px;
    border-radius:8px;
    margin-bottom:20px;
">
    <h2>Products</h2>

    <div style="position:relative;">
        🛒 Cart
        <span style="
            position:absolute;
            top:-10px;
            right:-15px;
            background:red;
            color:white;
            border-radius:50%;
            padding:5px 8px;
            font-size:12px;
        ">
            <?php echo $cart_count; ?>
        </span>
    </div>
</div>

<?php
$result = $conn->query("SELECT * FROM products");

while ($row = $result->fetch_assoc()) {
?>

    <div style="
        border:1px solid #ccc;
        padding:15px;
        margin:10px;
        border-radius:8px;
        box-shadow:0 2px 5px rgba(0,0,0,0.1);
        width:220px;
        display:inline-block;
        text-align:center;
    ">
        <img src="../assets/images/<?php echo $row['image']; ?>" 
             alt="<?php echo $row['name']; ?>" 
             style="width:150px;"><br>

        <h3><?php echo $row['name']; ?></h3>
        <p>KES <?php echo $row['price']; ?></p>

        <a href="cart.php?add=<?php echo $row['id']; ?>" style="
            background:#28a745;
            color:white;
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
        ">
            Add to Cart
        </a>
    </div>
    
    
<?php
}
?>

<?php
include("../includes/footer.php");
?>